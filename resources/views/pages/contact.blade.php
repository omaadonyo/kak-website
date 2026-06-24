@extends('layouts.public')

@section('title', 'Contact Us')
@section('meta_description', 'Get in touch with Kak Technical Services for a free consultation and quote. Call +256 (0)752 691 098 or visit us at Plot 6 Vubya Road, Kampala.')
@section('og_title', 'Contact Us - Kak Technical Services')
@section('og_image', asset('storage/media/hero-contact.jpg'))

@section('content')

{{-- Hero --}}
<section class="relative overflow-hidden" data-animate>
    @php $heroBg = $sectionData['hero']?->image?->url ?: 'https://images.unsplash.com/photo-1556761175-b413da4baf72?w=1600&q=80'; @endphp
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ $heroBg }}'); background-attachment: fixed;"></div>
    <div class="absolute inset-0 bg-navy-950/80 dark:bg-black/80"></div>
    <div class="relative z-10 py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div data-animate>
                <span class="inline-block px-3 py-1 rounded-full bg-fire/20 text-fire text-xs font-semibold tracking-wider uppercase mb-3 border border-fire/30">{{ $sectionData['hero']?->content['badge'] ?? 'Get In Touch' }}</span>
                <h1 class="text-4xl sm:text-5xl font-bold text-white mb-4">{{ $sectionData['hero']?->title ?? 'Contact Us' }}</h1>
                <p class="text-lg text-white/80 max-w-3xl mx-auto">{{ $sectionData['hero']?->description ?? 'We\'d love to hear from you. Reach out for a free consultation and quote.' }}</p>
            </div>
        </div>
    </div>
</section>

{{-- Contact Section --}}
<section class="relative bg-radial-circle from-white via-navy-50 to-white dark:from-black dark:via-navy-950/50 dark:to-black py-16 lg:py-24" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-5 gap-12">
            {{-- Form --}}
            <div class="lg:col-span-3" data-animate>
                <h2 class="text-2xl font-bold text-navy-800 dark:text-white mb-6">Send Us a Message</h2>
                <form id="contact-form" class="space-y-5">
                    @csrf
                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <label for="name" class="block text-sm font-medium text-navy-700 dark:text-white/80 mb-1.5">Full Name</label>
                            <input type="text" id="name" name="name" required
                                   class="w-full px-4 py-3 rounded-lg border border-navy-200 dark:border-navy-700 bg-white dark:bg-navy-950 text-navy-800 dark:text-white focus:ring-2 focus:ring-fire focus:border-transparent outline-none transition-all text-sm placeholder:text-navy-400">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-navy-700 dark:text-white/80 mb-1.5">Email Address</label>
                            <input type="email" id="email" name="email" required
                                   class="w-full px-4 py-3 rounded-lg border border-navy-200 dark:border-navy-700 bg-white dark:bg-navy-950 text-navy-800 dark:text-white focus:ring-2 focus:ring-fire focus:border-transparent outline-none transition-all text-sm placeholder:text-navy-400">
                        </div>
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-navy-700 dark:text-white/80 mb-1.5">Phone Number</label>
                        <input type="tel" id="phone" name="phone" placeholder="+256 XXX XXX XXX"
                               class="w-full px-4 py-3 rounded-lg border border-navy-200 dark:border-navy-700 bg-white dark:bg-navy-950 text-navy-800 dark:text-white focus:ring-2 focus:ring-fire focus:border-transparent outline-none transition-all text-sm placeholder:text-navy-400">
                    </div>
                    <div>
                        <label for="service" class="block text-sm font-medium text-navy-700 dark:text-white/80 mb-1.5">Service Needed</label>
                        <select id="service" name="service"
                                class="w-full px-4 py-3 rounded-lg border border-navy-200 dark:border-navy-700 bg-white dark:bg-navy-950 text-navy-800 dark:text-white focus:ring-2 focus:ring-fire focus:border-transparent outline-none transition-all text-sm">
                            <option value="">Select a service...</option>
                            <option value="plumbing">Plumbing</option>
                            <option value="electricals">Electricals</option>
                            <option value="carpentry">Carpentry</option>
                            <option value="civil-works">Civil Works</option>
                            <option value="painting">Painting</option>
                            <option value="tiling">Tiling</option>
                            <option value="roofing">Roofing</option>
                            <option value="landscaping">Landscaping</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label for="message" class="block text-sm font-medium text-navy-700 dark:text-white/80 mb-1.5">Message</label>
                        <textarea id="message" name="message" rows="4" required
                                  class="w-full px-4 py-3 rounded-lg border border-navy-200 dark:border-navy-700 bg-white dark:bg-navy-950 text-navy-800 dark:text-white focus:ring-2 focus:ring-fire focus:border-transparent outline-none transition-all text-sm resize-none placeholder:text-navy-400"></textarea>
                    </div>
                    <button type="submit"
                            class="w-full sm:w-auto px-8 py-3 rounded-lg bg-gradient-to-r from-fire to-fire-dark text-white font-semibold hover:from-fire-dark hover:to-fire transition-all shadow-lg shadow-fire/20 hover:shadow-xl hover:shadow-fire/30 text-sm">
                        Send Message
                    </button>
                </form>
            </div>

            {{-- Contact Info --}}
            <div class="lg:col-span-2 space-y-6" data-animate>
                <h2 class="text-2xl font-bold text-navy-800 dark:text-white mb-6">Contact Information</h2>

                <div class="bg-white dark:bg-navy-950 rounded-xl p-6 border border-navy-100 dark:border-white/10">
                    <div class="space-y-5">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-fire/10 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-fire" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-navy-800 dark:text-white text-sm">Office Address</h4>
                                <p class="text-sm text-navy-500 dark:text-white/60">Plot 6 Vubya Road</p>
                                <p class="text-sm text-navy-500 dark:text-white/60">P.O. Box 12087, Kampala, Uganda</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-fire/10 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-fire" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" /></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-navy-800 dark:text-white text-sm">Phone Numbers</h4>
                                <p class="text-sm text-navy-500 dark:text-white/60">+256 (0)752 691 098</p>
                                <p class="text-sm text-navy-500 dark:text-white/60">+256 414 288 739</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-fire/10 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-fire" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" /></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-navy-800 dark:text-white text-sm">Email</h4>
                                <p class="text-sm text-navy-500 dark:text-white/60">info@kaktechnical.co.ug</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-fire/10 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-fire" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-navy-800 dark:text-white text-sm">Working Hours</h4>
                                <p class="text-sm text-navy-500 dark:text-white/60">Mon - Fri: 8:00 AM - 6:00 PM</p>
                                <p class="text-sm text-navy-500 dark:text-white/60">Sat: 8:00 AM - 2:00 PM</p>
                                <p class="text-sm text-navy-500 dark:text-white/60">Emergency: 24/7</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-fire to-fire-dark rounded-xl p-6 text-white">
                    <h4 class="font-semibold mb-2">Need Urgent Help?</h4>
                    <p class="text-sm text-white/80 mb-4">Call our emergency line for immediate assistance.</p>
                    <a href="tel:+256752691098" class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm rounded-lg px-4 py-2 text-sm font-semibold hover:bg-white/30 transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" /></svg>
                        +256 (0)752 691 098
                    </a>
                </div>

                <a href="https://kak.pilotpager.xyz/login" target="_blank"
                   class="flex items-center gap-3 bg-white dark:bg-navy-950 rounded-xl p-5 border border-navy-100 dark:border-white/10 hover:border-fire/30 transition-all group">
                    <div class="w-12 h-12 rounded-lg bg-fire/10 flex items-center justify-center group-hover:bg-fire/20 transition-colors">
                        <svg class="w-6 h-6 text-fire" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" /></svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-navy-800 dark:text-white text-sm group-hover:text-fire transition-colors">Project Tracking Web App</h4>
                        <p class="text-xs text-navy-400 dark:text-white/50">Login to track your project progress</p>
                    </div>
                    <svg class="w-5 h-5 text-navy-400 ml-auto group-hover:text-fire transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Google Maps --}}
<section class="bg-white dark:bg-navy-950 py-8 border-t border-navy-100 dark:border-white/10" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-xl overflow-hidden border border-navy-200 dark:border-white/10 h-64 sm:h-80 lg:h-96">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.753786873956!2d32.5747!3d0.3136!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x177dbb7e3f5d5b5b%3A0x8f5c5b5b5b5b5b5b!2sKampala!5e0!3m2!1sen!2sug!4v1"
                width="100%"
                height="100%"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                class="grayscale dark:invert-[.85] hue-rotate-0">
            </iframe>
        </div>
    </div>
</section>

@endsection
