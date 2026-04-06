@extends('layouts.base')

@section('title', 'Inertia Competitions')

@section('content')
    <section class="bg-brand-red text-white py-16 px-4 sm:px-6 lg:px-8 rounded-[2rem]">
        <div class="mx-auto text-center">
            <h1 class="font-extrabold mb-4 tracking-tight text-white">
                Welcome to <span>Inertia Competitions</span>
            </h1>
            <h2 class="font-extrabold mb-4 tracking-tighter uppercase">
                Unstoppable <span class="text-gray-900">Momentum</span>
            </h2>
            <p class="font-medium text-red-100 max-w-2xl mx-auto">
                We bring you closer to the prizes you’ve always dreamed of.
            </p>
        </div>
    </section>

    <section class="mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h2 class="text-3xl font-bold text-gray-900 mb-6">Our Mission</h2>
        <p class="text-gray-600 text-lg mb-4 leading-relaxed">
            At <span class="font-bold text-brand-red">Inertia Competitions</span>, we believe that life-changing
            moments shouldn’t be reserved for the lucky few. Based in the UK, we are a premium prize-draw
            platform.
        </p>
        <p class="text-gray-600 text-lg leading-relaxed">
            We started with one simple goal: to disrupt the giveaway industry by offering <strong>better odds,
                total transparency, and guaranteed winners.</strong> Trust is everything, which is why the
            momentum never stops and our draws are always verifiable.
        </p>
    </section>

    <section class="bg-white py-16">
        <div class=" mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center mb-12">The Inertia Difference</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="group border-t-4 border-brand-red pt-6">
                    <h3 class="font-bold text-lg mb-2 group-hover:text-brand-red transition-colors">Guaranteed
                        Dates</h3>
                    <p class="text-gray-700 text-sm leading-relaxed">We never extend draw dates or roll over prizes.
                        When the timer hits zero, we draw a winner.</p>
                </div>
                <div class="group border-t-4 border-brand-red pt-6">
                    <h3 class="font-bold text-lg mb-2 group-hover:text-brand-red transition-colors">Incredible Odds</h3>
                    <p class="text-gray-700 text-sm leading-relaxed">We strictly cap ticket limits so you have a
                        realistic, exciting chance at the grand prize.</p>
                </div>
                <div class="group border-t-4 border-brand-red pt-6">
                    <h3 class="font-bold text-lg mb-2 group-hover:text-brand-red transition-colors">Total
                        Transparency</h3>
                    <p class="text-gray-700 text-sm leading-relaxed">All draws use certified random number generators
                        and are broadcast live for the community.</p>
                </div>
                <div class="group border-t-4 border-brand-red pt-6">
                    <h3 class="font-bold text-lg mb-2 group-hover:text-brand-red transition-colors">Real Winners</h3>
                    <p class="text-gray-700 text-sm leading-relaxed">No gimmicks. We proudly showcase our past winners
                        across all our social platforms.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
