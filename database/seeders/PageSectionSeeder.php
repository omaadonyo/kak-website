<?php

namespace Database\Seeders;

use App\Models\PageSection;
use Illuminate\Database\Seeder;

class PageSectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            // ========== HOME ==========
            ['page' => 'home', 'section' => 'hero', 'sort_order' => 0, 'title' => 'Expert Handyman Services in Kampala', 'subtitle' => 'Plumbing • Electricals • Carpentry • Civil Works', 'description' => 'Professional solutions for your home and office. Quality workmanship guaranteed.', 'content' => json_encode([
                'slides' => [
                    ['title' => 'Expert Handyman Services in Kampala', 'subtitle' => 'Plumbing • Electricals • Carpentry • Civil Works', 'description' => 'Professional solutions for your home and office. Quality workmanship guaranteed.'],
                    ['title' => 'Track Your Projects in Real-Time', 'subtitle' => 'From Booking to Completion — Stay Informed', 'description' => 'Use our online tracker to monitor progress, view timelines, and communicate with your assigned team.'],
                    ['title' => 'Quality Work, Every Time', 'subtitle' => 'Roofing • Painting • Tiling • Landscaping', 'description' => 'Over a decade of experience serving homes and businesses across Kampala.'],
                ],
            ])],
            ['page' => 'home', 'section' => 'stats', 'sort_order' => 1, 'content' => json_encode([
                'items' => [
                    ['number' => '12+', 'label' => 'Years Experience'],
                    ['number' => '500+', 'label' => 'Projects Completed'],
                    ['number' => '98%', 'label' => 'Client Satisfaction'],
                    ['number' => '24/7', 'label' => 'Emergency Support'],
                ],
            ])],
            ['page' => 'home', 'section' => 'clientele', 'sort_order' => 2, 'title' => 'Trusted By', 'subtitle' => null, 'content' => json_encode([
                'clients' => ['Stanbic Bank', 'MTN Uganda', 'Centenary Bank', 'Uganda Breweries', 'Airtel Uganda', 'Kampala City Council', 'Nile Breweries', 'Shell Uganda'],
            ])],
            ['page' => 'home', 'section' => 'services', 'sort_order' => 3, 'title' => 'Comprehensive Handyman Services', 'subtitle' => 'From plumbing to landscaping, we handle all your property maintenance needs with professionalism and care.', 'description' => 'Our Expertise', 'content' => json_encode([
                'items' => [
                    ['title' => 'Plumbing', 'description' => 'Pipe repairs, installations, drain cleaning & water heater services.', 'icon' => 'wrench'],
                    ['title' => 'Electricals', 'description' => 'Wiring, installations, repairs, and safety inspections.', 'icon' => 'zap'],
                    ['title' => 'Carpentry', 'description' => 'Custom furniture, cabinets, doors, and wood repairs.', 'icon' => 'hammer'],
                    ['title' => 'Civil Works', 'description' => 'Construction, renovations, concrete work & foundations.', 'icon' => 'building'],
                ],
            ])],
            ['page' => 'home', 'section' => 'projects', 'sort_order' => 4, 'title' => 'Track Your Projects in Real-Time', 'description' => 'Our web-based project tracking system lets you monitor every stage of your project — from booking to completion. Stay informed with live updates.', 'content' => json_encode([
                'badge' => 'Project Tracker',
            ])],
            ['page' => 'home', 'section' => 'gallery', 'sort_order' => 5, 'title' => 'Project Gallery', 'subtitle' => 'Browse through some of our recent projects. Click any image to view full size.', 'description' => 'Our Work', 'content' => json_encode([
                'images' => [
                    ['alt' => 'Professional tool set'],
                    ['alt' => 'Project planning'],
                    ['alt' => 'Construction site'],
                    ['alt' => 'Plumbing work'],
                    ['alt' => 'Electrical installation'],
                    ['alt' => 'Carpentry work'],
                    ['alt' => 'Painting job'],
                    ['alt' => 'Roofing installation'],
                    ['alt' => 'Tiling project'],
                    ['alt' => 'Landscaping design'],
                ],
            ])],
            ['page' => 'home', 'section' => 'why-us', 'sort_order' => 6, 'title' => 'Built on Trust and Quality', 'description' => 'Why Choose Us', 'content' => json_encode([
                'items' => [
                    ['title' => 'Licensed & Insured', 'description' => 'Fully licensed and insured for your peace of mind. All work meets Ugandan standards.'],
                    ['title' => 'Skilled Artisans', 'description' => 'Our team consists of highly trained and experienced professionals in every trade.'],
                    ['title' => 'Fast Response', 'description' => 'We respond within 24 hours and complete projects on time, every time.'],
                ],
            ])],
            ['page' => 'home', 'section' => 'cta', 'sort_order' => 7, 'title' => 'Ready to Get Started?', 'description' => 'Contact us today for a free consultation and quote. We\'ll help you with all your handyman needs.', 'content' => json_encode([
                'button_text' => 'Get a Free Quote',
                'phone' => '+256 (0)752 691 098',
            ])],

            // ========== ABOUT ==========
            ['page' => 'about', 'section' => 'hero', 'sort_order' => 0, 'title' => 'Who We Are', 'subtitle' => null, 'description' => 'Kak Technical Services Limited is a trusted handyman services company dedicated to delivering quality workmanship across Kampala, Uganda.', 'content' => json_encode(['badge' => 'About Us'])],
            ['page' => 'about', 'section' => 'story', 'sort_order' => 1, 'title' => 'Our Story', 'description' => "Founded with a vision to provide reliable, professional handyman services in Kampala, Kak Technical Services Limited has grown to become a trusted name in the industry. With over 12 years of experience, we have completed hundreds of projects ranging from simple repairs to complex renovations.\n\nOur team of skilled artisans brings expertise in plumbing, electricals, carpentry, civil works, painting, tiling, roofing, and landscaping. We pride ourselves on our attention to detail, punctuality, and commitment to customer satisfaction.\n\nLocated at Plot 6 Vubya Road, we serve both residential and commercial clients across Kampala and surrounding areas.", 'content' => json_encode([
                'stats' => [
                    ['number' => '12+', 'label' => 'Years in Business'],
                    ['number' => '500+', 'label' => 'Projects Done'],
                    ['number' => '50+', 'label' => 'Expert Staff'],
                    ['number' => '98%', 'label' => 'Happy Clients'],
                ],
            ])],
            ['page' => 'about', 'section' => 'mission', 'sort_order' => 2, 'title' => 'Our Mission & Vision', 'content' => json_encode([
                'mission' => ['title' => 'Our Mission', 'description' => 'To provide exceptional handyman services that exceed client expectations through quality workmanship, reliability, and professional integrity.'],
                'vision' => ['title' => 'Our Vision', 'description' => 'To be Uganda\'s most trusted handyman services company, setting the standard for quality and professionalism in the industry.'],
            ])],
            ['page' => 'about', 'section' => 'values', 'sort_order' => 3, 'title' => 'What We Stand For', 'description' => 'Our Values', 'content' => json_encode([
                'items' => [
                    ['title' => 'Quality', 'description' => 'We never compromise on quality. Every job is done right the first time.'],
                    ['title' => 'Integrity', 'description' => 'Honest pricing, transparent communication, and ethical practices.'],
                    ['title' => 'Reliability', 'description' => 'We show up on time and deliver as promised, every single time.'],
                    ['title' => 'Teamwork', 'description' => 'Our skilled team works together seamlessly to achieve the best results.'],
                ],
            ])],
            ['page' => 'about', 'section' => 'cta', 'sort_order' => 4, 'title' => 'Visit Our Office', 'description' => 'Plot 6 Vubya Road, Kampala, Uganda', 'content' => json_encode([
                'po_box' => 'P.O. Box 12087, Kampala, Uganda',
            ])],

            // ========== SERVICES ==========
            ['page' => 'services', 'section' => 'hero', 'sort_order' => 0, 'title' => 'Our Services', 'subtitle' => null, 'description' => 'Professional handyman services tailored to your needs. Quality workmanship guaranteed.', 'content' => json_encode(['badge' => 'What We Do'])],
            ['page' => 'services', 'section' => 'services', 'sort_order' => 1, 'title' => 'Comprehensive Services', 'subtitle' => 'From plumbing to landscaping, we have you covered.', 'content' => json_encode([
                'items' => [
                    ['title' => 'Plumbing', 'description' => 'Expert plumbing services for residential and commercial properties. From fixing leaky faucets to complete pipe installations, our licensed plumbers handle it all.', 'features' => ['Pipe repairs & installations', 'Drain cleaning', 'Water heater services', 'Bathroom & kitchen plumbing', 'Emergency repairs', 'Water tank installations']],
                    ['title' => 'Electricals', 'description' => 'Safe and reliable electrical services by certified electricians. We handle everything from minor repairs to full rewiring projects.', 'features' => ['House wiring & rewiring', 'Switch & socket installation', 'Lighting installations', 'Circuit breaker repairs', 'Electrical inspections', 'Generator connections']],
                    ['title' => 'Carpentry', 'description' => 'Custom carpentry and woodwork solutions. Our skilled carpenters create beautiful, functional pieces that enhance your space.', 'features' => ['Custom furniture', 'Cabinet making', 'Door installation & repair', 'Wooden flooring', 'Shelving units', 'Deck & pergola construction']],
                    ['title' => 'Civil Works', 'description' => 'Comprehensive civil construction and renovation services. From foundations to finishing, we deliver structural excellence.', 'features' => ['Foundation work', 'Concrete & masonry', 'Renovations & extensions', 'Wall construction', 'Floor screeding', 'Waterproofing']],
                    ['title' => 'Painting', 'description' => 'Transform your space with professional painting services. We use premium paints and techniques for a flawless finish.', 'features' => ['Interior painting', 'Exterior painting', 'Texture finishes', 'Wallpaper installation', 'Ceiling painting', 'Color consultation']],
                    ['title' => 'Tiling', 'description' => 'Professional tiling services for floors, walls, and custom patterns. Precision and perfection in every tile.', 'features' => ['Floor tiling', 'Wall tiling', 'Kitchen backsplashes', 'Bathroom tiling', 'Commercial tiling', 'Grouting & sealing']],
                    ['title' => 'Roofing', 'description' => 'Durable and reliable roofing solutions. We install, repair, and maintain all types of roofing systems.', 'features' => ['Iron sheet roofing', 'Tile roofing', 'Roof repairs', 'Gutter installation', 'Ceiling installation', 'Waterproofing']],
                    ['title' => 'Landscaping', 'description' => 'Transform your outdoor spaces with our professional landscaping services. From garden design to maintenance.', 'features' => ['Garden design', 'Lawn installation', 'Tree planting', 'Irrigation systems', 'Paving & walkways', 'Outdoor lighting']],
                ],
            ])],
            ['page' => 'services', 'section' => 'cta', 'sort_order' => 2, 'title' => 'Need a Service Not Listed?', 'description' => 'Contact us and we\'ll find a solution for your specific handyman needs.'],

            // ========== CONTACT ==========
            ['page' => 'contact', 'section' => 'hero', 'sort_order' => 0, 'title' => 'Contact Us', 'subtitle' => null, 'description' => 'We\'d love to hear from you. Reach out for a free consultation and quote.', 'content' => json_encode(['badge' => 'Get In Touch'])],
            ['page' => 'contact', 'section' => 'info', 'sort_order' => 1, 'title' => 'Contact Information', 'content' => json_encode([
                'address' => ['label' => 'Office Address', 'line1' => 'Plot 6 Vubya Road', 'line2' => 'P.O. Box 12087, Kampala, Uganda'],
                'phones' => ['label' => 'Phone Numbers', 'numbers' => ['+256 (0)752 691 098', '+256 414 288 739']],
                'email' => ['label' => 'Email', 'address' => 'info@kaktechnical.co.ug'],
                'hours' => ['label' => 'Working Hours', 'lines' => ['Mon - Fri: 8:00 AM - 6:00 PM', 'Sat: 8:00 AM - 2:00 PM', 'Emergency: 24/7']],
            ])],
            ['page' => 'contact', 'section' => 'form', 'sort_order' => 2, 'title' => 'Send Us a Message', 'subtitle' => null, 'description' => null, 'content' => json_encode([
                'services' => ['Plumbing', 'Electricals', 'Carpentry', 'Civil Works', 'Painting', 'Tiling', 'Roofing', 'Landscaping', 'Other'],
            ])],
            ['page' => 'contact', 'section' => 'map', 'sort_order' => 3, 'content' => json_encode([
                'embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15959.123456789!2d32.581233!3d0.313600!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x177dbb4c5ef5b5a1%3A0x2e5b5c5f5b5c5f!2sKampala%2C+Uganda!5e0!3m2!1sen!2s!4v1',
            ])],

            // ========== HOW IT WORKS ==========
            ['page' => 'how-it-works', 'section' => 'hero', 'sort_order' => 0, 'title' => 'How It Works', 'subtitle' => null, 'description' => 'Getting started with Kak Technical Services is easy. Here\'s how our process works.', 'content' => json_encode(['badge' => 'Simple Process'])],
            ['page' => 'how-it-works', 'section' => 'steps', 'sort_order' => 1, 'title' => 'Simple Steps to Get Started', 'content' => json_encode([
                'steps' => [
                    ['step' => '01', 'title' => 'Book a Service', 'description' => 'Reach out to us via phone, email, or our contact form. Tell us about the service you need. We\'ll listen carefully to understand your requirements and provide a transparent quote.'],
                    ['step' => '02', 'title' => 'We Visit & Assess', 'description' => 'Our skilled team visits your location at a scheduled time. We conduct a thorough assessment of the work needed, discuss options, and finalize the scope of work.'],
                    ['step' => '03', 'title' => 'Work Commences', 'description' => 'Once you approve, our team gets to work. We use high-quality materials and proven techniques. You\'ll receive regular updates on progress through our project tracking system.'],
                    ['step' => '04', 'title' => 'Track Online', 'description' => 'Use our web-based project tracker to follow your project in real-time. See the current status, view timelines, and contact your team directly. Stay informed every step of the way.'],
                    ['step' => '05', 'title' => 'Completion & Feedback', 'description' => 'We complete the work to the highest standards and conduct a final inspection. Your satisfaction is our priority. We welcome your feedback and are always happy to help.'],
                ],
            ])],
            ['page' => 'how-it-works', 'section' => 'features', 'sort_order' => 2, 'title' => 'Project Tracking Features', 'description' => 'Why Use Our Tracker', 'content' => json_encode([
                'items' => [
                    ['title' => 'Real-Time Updates', 'description' => 'See project status changes as they happen.'],
                    ['title' => 'Timeline View', 'description' => 'Track milestones and completion dates.'],
                    ['title' => 'Team Assignment', 'description' => 'See which team is working on your project.'],
                    ['title' => 'Direct Communication', 'description' => 'Message your project team directly.'],
                ],
            ])],
            ['page' => 'how-it-works', 'section' => 'cta', 'sort_order' => 3, 'title' => 'Ready to Start Your Project?', 'description' => 'Contact us today and experience the Kak Technical difference.'],

            // ========== PROJECTS ==========
            ['page' => 'projects', 'section' => 'hero', 'sort_order' => 0, 'title' => 'Project Tracker', 'subtitle' => null, 'description' => 'Monitor your projects in real-time. From booking to completion, stay informed every step of the way.', 'content' => json_encode(['badge' => 'Web App'])],
            ['page' => 'projects', 'section' => 'board', 'sort_order' => 1, 'title' => 'All Projects', 'content' => json_encode([
                'filters' => ['All Projects', 'Booked', 'In Progress', 'Review', 'Completed'],
            ])],
        ];

        foreach ($sections as $data) {
            $existing = PageSection::where('page', $data['page'])
                ->where('section', $data['section'])
                ->where('locale', 'en')
                ->first();

            if (!$existing) {
                PageSection::create(array_merge($data, ['locale' => 'en', 'is_active' => true]));
            }
        }
    }
}
