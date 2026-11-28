#!/usr/bin/env bash
# Make CDN-ready copies of an image for assets.washbearchess.club/images/.
#
# Usage: scripts/image-variants.sh [options] <source-image> [name]
#
#   name   Base filename for the outputs (default: source filename, slugified).
#
# Options:
#   -o DIR       Output directory (default: <source dir>/<name>/)
#   -q QUALITY   WebP quality 0-100 (default: 90)
#   -u           Allow upscaling: --large/--medium/--small are always exactly
#                2400/1200/600px wide, even if the source is narrower.
#                Without -u, a variant is capped at the source width.
#
# Outputs, for name "foo":
#   foo.<ext>          untouched copy of the source
#   foo.webp           source converted to WebP at original size
#   foo--full.webp     original size
#   foo--large.webp    2400px wide
#   foo--medium.webp   1200px wide
#   foo--small.webp    600px wide
#
# Requires: cwebp and ImageMagick (brew install webp imagemagick)
set -euo pipefail

usage() { sed -n '2,23p' "$0" | sed 's/^# \{0,1\}//'; exit "${1:-0}"; }

out_dir=""
quality=90
upscale=0
while getopts "o:q:uh" opt; do
  case $opt in
    o) out_dir=$OPTARG ;;
    q) quality=$OPTARG ;;
    u) upscale=1 ;;
    h) usage 0 ;;
    *) usage 1 ;;
  esac
done
shift $((OPTIND - 1))
[ $# -ge 1 ] || usage 1

src=$1
[ -f "$src" ] || { echo "No such file: $src" >&2; exit 1; }
for cmd in cwebp magick; do
  command -v "$cmd" >/dev/null || { echo "Missing $cmd (brew install webp imagemagick)" >&2; exit 1; }
done

base=$(basename "$src")
ext=${base##*.}
ext=$(printf '%s' "$ext" | tr '[:upper:]' '[:lower:]')
default_name=$(printf '%s' "${base%.*}" | tr '[:upper:] _' '[:lower:]--' | tr -cd 'a-z0-9.-')
name=${2:-$default_name}
out_dir=${out_dir:-"$(dirname "$src")/$name"}
mkdir -p "$out_dir"

src_width=$(magick identify -format '%w' "$src[0]")

# cwebp reads PNG/JPEG/TIFF/WebP; anything else goes through ImageMagick first.
webp_input=$src
tmp=""
case $ext in
  png|jpg|jpeg|tif|tiff|webp) ;;
  *) tmp=$(mktemp -t image-variants).png; magick "$src[0]" "$tmp"; webp_input=$tmp ;;
esac
trap '[ -n "$tmp" ] && rm -f "$tmp"' EXIT

to_webp() { # <width> <dest>
  local resize=()
  [ "$1" != "$src_width" ] && resize=(-resize "$1" 0)
  cwebp -quiet -q "$quality" -alpha_q 100 -metadata none ${resize[@]+"${resize[@]}"} "$webp_input" -o "$2"
}

cp "$src" "$out_dir/$name.$ext"
to_webp "$src_width" "$out_dir/$name.webp"
cp "$out_dir/$name.webp" "$out_dir/$name--full.webp"

for pair in large:2400 medium:1200 small:600; do
  size=${pair%%:*}
  width=${pair##*:}
  if [ "$upscale" -eq 0 ] && [ "$width" -gt "$src_width" ]; then
    width=$src_width
  fi
  to_webp "$width" "$out_dir/$name--$size.webp"
done

echo "Wrote to $out_dir:"
for f in "$out_dir/$name.$ext" "$out_dir/$name.webp" "$out_dir/$name"--{full,large,medium,small}.webp; do
  magick identify -format "  %f  %wx%h  %b\n" "$f[0]"
done
