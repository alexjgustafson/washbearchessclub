@extends('_layouts.main')

@section('body')
    <div class="mb-8 text-center">
        <h2 class="text-3xl font-bold block">Washbear Chess Club Retro Graphic T-Shirt</h2>
        <div class="text-center text-xs mt-4 block">
            <a href="/">&lt; Home</a>
        </div>
    </div>
    <div class="prose mx-auto dark:prose-invert">

        <p>Represent the Washbear Chess Club with this retro graphic on your chest.</p>

        <div class="my-8">
            @img([
                'src' => 'washbear-chess-club-logo--medium.webp',
                'class' => 'h-auto max-w-full mx-auto',
                'alt' => 'The Washbear Chess Club logo: a raccoon leaning on a white chess pawn beside a retro striped badge reading Washbear Chess Club, Est 2025, with a checkered pattern.'
            ])
        </div>

        <h4>Shirt Details</h4>
        <p>$38 per shirt.</p>
        <p>The club logo is printed on a black premium Bella+Canvas t-shirt (soft style, lightweight).</p>

        <figure>
            @img([
                'src' => 'miley-2026-shirt--medium.webp',
                'class' => 'h-auto max-w-full rounded-lg',
                'alt' => 'Bryan Miley wearing the black Washbear Chess Club shirt while playing a game at board 7 of a team chess tournament.',
                'width' => '1200',
                'height' => '1600'
            ])
            <figcaption>Bryan Miley sporting the shirt at the 2026 KY Team Open Championship</figcaption>
        </figure>

        <h4>How to Order</h4>
        <p>Orders and payment must be given to Alex by <strong>December 26th, 2026</strong>. The <a href="/tournaments/yule-cats-hangover">Yule Cat's Hangover</a> is your last chance to order.</p>
        <p>Contact Alex to place your order and arrange payment:</p>
        <ul>
            <li>Phone or text: <a href="tel:+15024723042">502-472-3042</a></li>
            <li>Email: <a href="mailto:alexjgustafson@gmail.com">alexjgustafson@gmail.com</a></li>
        </ul>

        <h4>Pickup</h4>
        <p>We can't ship shirts. Pick yours up at our Tuesday meetup at Awry Brewing, or arrange another local pickup with Alex.</p>
    </div>
@endsection
