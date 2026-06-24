<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => 'Essential Plumbing Tips for Kampala Homeowners',
                'slug' => 'essential-plumbing-tips-kampala',
                'content' => "<h2>Preventative Maintenance Saves Money</h2>
<p>Regular plumbing maintenance can prevent costly emergencies. Here are our top tips for Kampala homeowners:</p>
<h3>Check for Leaks Regularly</h3>
<p>Inspect under sinks, around toilets, and near water heaters monthly. Even a small drip wastes thousands of litres of water annually.</p>
<h3>Know Your Main Water Valve</h3>
<p>Every homeowner should know where their main water shut-off valve is located. In case of a burst pipe, turning this off quickly can prevent extensive water damage.</p>
<h3>Don't Ignore Slow Drains</h3>
<p>Slow drains often indicate a developing blockage. Use natural cleaners like baking soda and vinegar before reaching for harsh chemicals.</p>
<h3>Prepare for Dry Season</h3>
<p>During Kampala's dry months, water pressure can fluctuate. Consider installing a pressure regulator to protect your pipes and appliances.</p>
<p>Need professional plumbing help? <a href=\"/contact\">Contact Kak Technical Services</a> for expert assistance.</p>",
                'excerpt' => 'Prevent costly plumbing emergencies with these essential maintenance tips from Kampala\'s trusted handyman experts.',
                'author' => 'Kak Technical Services',
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'How Our Project Tracker Keeps You Informed',
                'slug' => 'project-tracker-keeps-you-informed',
                'content' => "<h2>Real-Time Project Visibility</h2>
<p>At Kak Technical Services, we believe in complete transparency. That is why we developed our web-based project tracking system.</p>
<h3>What is the Project Tracker?</h3>
<p>Our project tracker is a web application that lets you monitor every stage of your service project — from the moment you book to final completion.</p>
<h3>Key Features</h3>
<ul>
<li><strong>Live Status Updates:</strong> See in real-time whether your project is Booked, In Progress, Under Review, or Completed.</li>
<li><strong>Timeline View:</strong> Track key milestones and expected completion dates.</li>
<li><strong>Team Visibility:</strong> See which skilled artisans are assigned to your project.</li>
<li><strong>Direct Communication:</strong> Message your project team directly through the platform.</li>
</ul>
<h3>How to Access</h3>
<p>Simply visit <a href=\"https://kak.pilotpager.xyz/login\" target=\"_blank\">our web app</a> and log in with your credentials. You will receive access details when you book your first service.</p>
<p>Our project tracker puts you in control. No more guessing about project status — see it for yourself, anytime.</p>",
                'excerpt' => 'Stay informed with our real-time project tracking system. Monitor your service project from booking to completion.',
                'author' => 'Kak Technical Services',
                'is_published' => true,
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => '5 Signs You Need Professional Electrical Services',
                'slug' => 'signs-need-professional-electrical-services',
                'content' => "<h2>Don't Ignore These Warning Signs</h2>
<p>Electrical issues can be dangerous. Here are five signs that it is time to call a certified electrician:</p>
<h3>1. Frequent Circuit Breaker Trips</h3>
<p>If your circuit breaker trips regularly, it indicates an overloaded circuit or a faulty appliance. This is a fire hazard that requires professional attention.</p>
<h3>2. Flickering or Dimming Lights</h3>
<p>Lights that flicker when you turn on appliances may indicate loose wiring or an overloaded circuit. Both issues need an expert assessment.</p>
<h3>3. Warm or Discoloured Outlets</h3>
<p>An outlet that feels warm to the touch or shows signs of discolouration is a serious fire risk. Turn off the circuit and call an electrician immediately.</p>
<h3>4. Burning Smells</h3>
<p>A persistent burning smell near outlets, switches, or your electrical panel indicates overheating wires. This requires immediate emergency service.</p>
<h3>5. Outdated Wiring</h3>
<p>If your home or office has old wiring (aluminium or cloth-insulated), it may not handle modern electrical loads safely. Upgrading can prevent hazards.</p>
<p>For professional electrical inspections and repairs, <a href=\"/contact\">contact Kak Technical Services</a>. Our certified electricians ensure your safety.</p>",
                'excerpt' => 'Recognise the warning signs of electrical problems before they become dangerous. Expert advice from Kak Technical Services.',
                'author' => 'Kak Technical Services',
                'is_published' => true,
                'published_at' => now()->subDay(),
            ],
        ];

        foreach ($posts as $data) {
            Post::create($data);
        }
    }
}
