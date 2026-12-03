---
eventId: 13
title: 'Trash Panda Throwdown #10'
gameFormat: '3SS, G/60;+30'
location: 'Louisville, KY'
entryFee: '$20'
date: 'January 16, 2027'
complete: false
crosstable: ''
study: ''
---

@extends('_layouts.tournament')

@section('body')
    <h3>Welcome To Washbear Chess Club! 🦝♟️♣️</h3>
    <p>When you see a good time control, look for a better one. That's how Washbear Chess Club found the beauty of G/60;+30.</p>
    <p>Grab a free coffee, settle in for three classical games, and enjoy playing at a venue dedicated to chess.</p>

    <h2 id="registration">Registration</h2>
    <ul>
        <li>Entry fee: $20.</li>
        <li>Pay in cash on site or <a href="#contact">contact Alex</a> for Venmo.</li>
        <li>Register online <a href="#online-registration">using the Google Form below</a> (or <a href="#contact">contact Alex</a>) to secure your spot. On-site registration accepted up to capacity.</li>
    </ul>

    <h2 id="format">Format</h2>
    <ul>
        <li>3 Rounds Swiss System</li>
        <li>G/60;+30</li>
        <li>Ratings-based sections determined at TD discretion. We'll use one Open section unless the number of players or the rating spread warrants splitting into multiple sections.</li>
        <li>Clocks and sets provided.</li>
        <li>US Chess Federation membership is required.</li>
        <li><a href="/rulebook">Players should review the Washbear Chess Club Rulebook.</a></li>
        <li>Players may schedule one half-point bye if requested before Round 1 pairings. After Round 1, bye requests cannot be rescinded.</li>
    </ul>

    <h2 id="prizes">Prizes</h2>
    <p>$8 per player goes into the prize fund for that player's section. 1st place in each section wins the entire fund.</p>

    <h2 id="schedule">Schedule</h2>
    <ul>
        <li>January 16, 2027</li>
        <li>Registration: 9:30am - 10am</li>
        <li>Round 1: 10:15am</li>
        <li>Round 2: 1:00pm</li>
        <li>Round 3: ASAP</li>
    </ul>

    <h2 id="location">Location</h2>
    <address class="block">
        Chess Education Foundation<br/>
        2908 Brownsboro Road<br/>
        Louisville KY 40206
    </address>
    <p><a href="https://maps.app.goo.gl/TXCfGaWw1ZJRt9nN6">Open in Google Maps</a></p>

    <h3 id="directions">Directions</h3>
    <p>From I-71 take the Zorn Ave exit towards Brownsboro Road.</p>
    <p>Turn right onto Brownsboro Road.</p>
    <p>The Chess Education Foundation is on the left, just past the Shell station.</p>
    <p>For parking, pass the building and turn left on Crescent Avenue. Immediately turn left to park in the rear of the building.</p>
    <p>
        @img([
            'src' => 'chess-education-foundation-directions--medium.webp',
            'alt' => 'Chess Education Foundation from Satellite View'
        ])
    </p>

@endsection

@section('entry-form')
    <div class="prose mx-auto mt-16">
        <h2 id="online-registration" class="mb-8">Online Registration</h2>
    </div>
    <p class="bg-gray-100 mx-auto w-full flex justify-center p-4 lg:w-1/2 lg:rounded-xl shadow-lg shadow-gray-500 mb-8">
        <iframe
            src="https://docs.google.com/forms/d/e/1FAIpQLSf4Pzk_8PcrT4aAoefcntL3qS5uubrL53nf9FiXpVQsKjk77A/viewform?embedded=true"
            width="640"
            height="918"
            title="Google form to register for the tournament">
            Loading…
        </iframe>
    </p>
@endsection

@section('secondary-body')
    <h2 id="contact">Contact</h2>
    <ul>
        <li>Alex Gustafson</li>
        <li>alexjgustafson@gmail.com</li>
        <li>(502) 472-3042</li>
    </ul>

    <h2>Amenities</h2>
    <p>Complimentary water and coffee will be provided.</p>
    <p>Chess Education Foundation maintains an assortment of snacks and drinks available for sale.</p>

    <h2 id="post-tournament">Post-Tournament Hangout</h2>
    <p>All players and friends are invited for dinner/drinks after the tournament.</p>
    <address class="block">
        El Nopal<br/>
        811 Eastern Parkway<br/>
        Louisville, KY 40217<br/>
    </address>
    <p><a href="https://maps.app.goo.gl/a33wMDumAhrmQzSR8">Open directions in Google Maps</a></p>


    <h2 id="lunch">Lunch</h2>
    <p>There's plenty of time for a lunch break between rounds 1 and 2. A fridge is available to store your packed lunch as well.</p>

    <h3>Nearby Food Options</h3>
    <h4>Walkable</h4>
    <ul>
        <li>Lee's Famous Recipe Chicken</li>
        <li>Shell Station (Convenience Store)</li>
    </ul>
    <h4>Short drive</h4>
    <ul>
        <li>Asian Wok</li>
        <li>Blue Dog Bakery & Cafe</li>
        <li>CM Chicken (Korean Fried Chicken)</li>
        <li>Cafe Aroma (Mexican)</li>
        <li>Caffe Classico (European)</li>
        <li>Caspian Grill Persian Bistro</li>
        <li>Derby City Pizza Co. Express</li>
        <li>FABD Smokehouse</li>
        <li>Good Morning Breakfast & Brunch</li>
        <li>The Grape Leaf (Mediterranean)</li>
        <li>Heine Bros (Coffee Shop)</li>
        <li>Joely's Restaurant and Bar (Mexican)</li>
        <li>Kroger</li>
        <li>The Manhattan Project (Bar & Grill)</li>
        <li>Mesh Louisville (Contemporary American)</li>
        <li>Momma's Mustard, Pickles & BBQ</li>
        <li>Osaka (Sushi)</li>
        <li>Parlour (Pizza)</li>
        <li>Red Hog Restaurant & Butcher Shop</li>
        <li>SmashD on Frankfort (Hamburgers)</li>
        <li>Subway</li>
        <li>Taco Bell</li>
        <li>Taqueria Los Gorditos</li>
    </ul>

@endsection
