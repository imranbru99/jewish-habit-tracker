@extends('layouts.app')

@section('title', 'Mitzvahabit')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Judaism</p>
        <h1>Mitzvahabit</h1>
        <p>Mitzvahabit checks one daily practice you chose for yourself, the streak, and the day you missed it.</p>
        <p>Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Habits</a></div>
        <ul><li><strong>Practice</strong> — recorded on each habits row.</li><li><strong>Day</strong> — recorded on each habits row.</li><li><strong>Kept</strong> — recorded on each habits row.</li><li><strong>Streak</strong> — recorded on each habits row.</li><li><strong>Missed</strong> — recorded on each habits row.</li><li><strong>Sphere</strong> — recorded on each habits row.</li><li><strong>Note</strong> — recorded on each habits row.</li></ul>
    </div>
</section>
@endsection
