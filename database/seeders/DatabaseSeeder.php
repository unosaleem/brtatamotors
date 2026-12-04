<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Faq;
use App\Models\Offer;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\Video;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@brtatamotors.com'],
            [
                'name' => 'BR Tata Motors Admin',
                'password' => Hash::make('BrTata@2026'),
            ]
        );

        Setting::current();

        Slider::updateOrCreate(
            ['title' => 'BR Tata Motors — Think Tata Motors Think BR'],
            [
                'badge' => 'Authorized Showroom',
                'link' => '#models',
                'image' => 'sliders/brtata-banner.jpg',
                'mobile_image' => 'sliders/mobile-banner.jpg',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        Slider::updateOrCreate(
            ['title' => 'BR Tata Motors Lucknow — Festive & Exchange Benefits'],
            [
                'badge' => 'Best Deals',
                'link' => '#offers',
                'image' => 'sliders/tata-showroom-banner.jpg',
                'mobile_image' => 'sliders/mobile-banner.jpg',
                'sort_order' => 2,
                'is_active' => true,
            ]
        );

        $cars = [
            [
                'name' => 'Tata Punch',
                'category' => 'SUV',
                'tagline' => 'The no-compromise SUV',
                'engine_details' => '1.2L Revotron Engine',
                'power_details' => '87.8 PS @ 6000 rpm',
                'transmission' => '5 Speed MT / AMT',
                'variants_info' => '31 Variants available',
                'price' => '₹6,19,990*',
                'ex_showroom_price' => '₹6,19,990*',
                'image' => 'cars/punch.png',
                'description' => '5-Star GNCAP safety-rated micro SUV with commanding ground clearance and iCNG/Petrol choices.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Tata Nexon',
                'category' => 'SUV',
                'tagline' => "It's #WayAhead",
                'engine_details' => '1.2L Turbo / 1.5L Diesel',
                'power_details' => '120 PS / 115 PS',
                'transmission' => '6 Speed MT / DCA',
                'variants_info' => '51 Variants available',
                'price' => '₹8,89,990*',
                'ex_showroom_price' => '₹8,89,990*',
                'image' => 'cars/nexon.png',
                'description' => "India's iconic compact SUV with futuristic styling, 6 airbags standard, and 5-star Global NCAP rating.",
                'sort_order' => 2,
            ],
            [
                'name' => 'Tata Tiago',
                'category' => 'Hatchback',
                'tagline' => "It's a Chill Car",
                'engine_details' => '1.2L Revotron Engine',
                'power_details' => '86 PS @ 6000 rpm',
                'transmission' => '5 Speed MT / AMT',
                'variants_info' => '17 Variants available',
                'price' => '₹4,99,990*',
                'ex_showroom_price' => '₹4,99,990*',
                'image' => 'cars/tiago.png',
                'description' => 'Zippy city hatchback available in Petrol and twin-cylinder iCNG with best-in-class safety.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Tata Altroz',
                'category' => 'Hatchback',
                'tagline' => 'The Gold Standard',
                'engine_details' => '1.2L Revotron Engine',
                'power_details' => '88 PS @ 6000 rpm',
                'transmission' => '5 Speed MT / 6 Speed DCA',
                'variants_info' => '46 Variants available',
                'price' => '₹6,64,990*',
                'ex_showroom_price' => '₹6,64,990*',
                'image' => 'cars/altroz.png',
                'description' => 'Premium hatchback built on ALFA architecture with voice-assisted sunroof and 360-degree camera.',
                'sort_order' => 4,
            ],
            [
                'name' => 'Tata Tigor',
                'category' => 'Sedan',
                'tagline' => 'Sedan for the Stars',
                'engine_details' => '1.2L Revotron Engine',
                'power_details' => '86 PS @ 6000 rpm',
                'transmission' => '5 Speed MT / AMT',
                'variants_info' => 'Petrol & Twin-Cylinder iCNG',
                'price' => '₹6,00,000*',
                'ex_showroom_price' => '₹6,00,000*',
                'image' => 'cars/tiago.jpg',
                'description' => 'Spacious compact sedan with plush cabin comfort, 419L boot space, and high fuel efficiency.',
                'sort_order' => 5,
            ],
            [
                'name' => 'Tata Curvv',
                'category' => 'SUV',
                'tagline' => 'Shaped for You',
                'engine_details' => '1.2L Hyperion GDi / Kryojet',
                'power_details' => '125 PS @ 5000 rpm',
                'transmission' => '6 Speed MT / 7 Speed DCA',
                'variants_info' => 'SUV Coupé · Petrol, Diesel & EV',
                'price' => '₹9,99,990*',
                'ex_showroom_price' => '₹9,99,990*',
                'image' => 'cars/nexon.jpg',
                'description' => "India's bold SUV Coupé blending sporty aerodynamics, ADAS Level 2, and panoramic sunroof.",
                'sort_order' => 6,
            ],
            [
                'name' => 'Tata Harrier',
                'category' => 'SUV',
                'tagline' => 'Above All',
                'engine_details' => '2.0L Kryotec Turbo Diesel',
                'power_details' => '170 PS @ 3750 rpm',
                'transmission' => '6 Speed MT / 6 Speed AT',
                'variants_info' => '5-Star BNCAP Rated',
                'price' => '₹14,99,000*',
                'ex_showroom_price' => '₹14,99,000*',
                'image' => 'cars/punch.jpg',
                'description' => 'Commanding 5-seater flagship SUV built on OMEGARC platform derived from Land Rover D8.',
                'sort_order' => 7,
            ],
            [
                'name' => 'Tata Safari',
                'category' => 'SUV',
                'tagline' => 'Reclaim Your Life',
                'engine_details' => '2.0L Kryotec Turbo Diesel',
                'power_details' => '170 PS @ 3750 rpm',
                'transmission' => '6 Speed MT / 6 Speed AT',
                'variants_info' => '6 & 7 Seater Configurations',
                'price' => '₹15,49,000*',
                'ex_showroom_price' => '₹15,49,000*',
                'image' => 'cars/altroz.jpg',
                'description' => 'Iconic luxury 3-row SUV with ventilated captain seats, boss mode, and Level 2 ADAS.',
                'sort_order' => 8,
            ],
            [
                'name' => 'Tata Punch.ev',
                'category' => 'Electric',
                'tagline' => 'Pure Electric SUV',
                'engine_details' => 'act.ev Pure EV Architecture',
                'power_details' => '122 PS Instant Torque',
                'transmission' => 'Single Speed Automatic',
                'variants_info' => 'Up to 421 km Certified Range',
                'price' => '₹9,99,000*',
                'ex_showroom_price' => '₹9,99,000*',
                'image' => 'cars/punch.png',
                'description' => 'Zero-emission electric SUV with Arcade.ev, 360° surround view, and fast DC charging.',
                'sort_order' => 9,
            ],
            [
                'name' => 'Tata Nexon.ev',
                'category' => 'Electric',
                'tagline' => 'The Game Changer EV',
                'engine_details' => 'Ziptron High-Voltage EV',
                'power_details' => '145 PS Instant Torque',
                'transmission' => 'Single Speed Automatic',
                'variants_info' => 'Up to 489 km Certified Range',
                'price' => '₹12,49,000*',
                'ex_showroom_price' => '₹12,49,000*',
                'image' => 'cars/nexon.png',
                'description' => "India's #1 electric SUV with V2V & V2L charging, 12.3-inch Harman touchscreen, and 5-star safety.",
                'sort_order' => 10,
            ],
        ];

        foreach ($cars as $carData) {
            Car::updateOrCreate(
                ['slug' => str($carData['name'])->slug()->toString()],
                $carData + ['is_active' => true]
            );
        }

        $offers = [
            [
                'title' => 'Festive & Consumer Benefits',
                'description' => 'Avail exciting cash discounts, dealer privileges, and priority delivery on select Tata models at BR Tata Motors Lucknow.',
                'image' => 'offers/tata-festive-offer.jpg',
                'badge' => 'LIMITED TIME',
            ],
            [
                'title' => 'Old Car Exchange Bonus',
                'description' => 'Get best resale evaluation for your existing vehicle plus special exchange bonus when upgrading to a new Tata SUV or hatchback.',
                'image' => 'offers/tata-exchange-offer.jpg',
                'badge' => 'EXCHANGE',
            ],
            [
                'title' => 'Tata EV & Low EMI Plans',
                'description' => 'Flexible car finance options with low down payment, fast loan approval, and green EV benefits.',
                'image' => 'offers/tata-ev-offer.jpg',
                'badge' => 'FINANCE & EV',
            ],
        ];

        foreach ($offers as $offerData) {
            Offer::updateOrCreate(
                ['title' => $offerData['title']],
                $offerData + ['is_active' => true]
            );
        }

        Video::firstOrCreate(
            ['url' => 'https://www.youtube.com/watch?v=x4S8iS0f28I'],
            ['title' => 'Explore Tata Motors Range at BR Tata', 'is_active' => true]
        );

        $testimonials = [
            [
                'customer_name' => 'Arif Khan',
                'car_model' => 'BR Tata Motors Lucknow Customer',
                'content' => 'For all the Tata Lovers, the newly opened Tata Sales Outlet would be a go to place among all potential buyers! Must visit outlet if you value care, exceptional hospitality and unparallel services experience! Thanks, BR Tata Motor Lucknow.',
                'rating' => 5,
                'sort_order' => 1,
            ],
            [
                'customer_name' => 'Deepak Vohra',
                'car_model' => 'Tata Tigor Owner',
                'content' => 'I was researching many sedan cars from other brands, but believe me the kind of feel and comfort I experience from Tigor is truly a masterpiece. Mostly, I am satisfied with the customer service of BR Tata Motors.',
                'rating' => 5,
                'sort_order' => 2,
            ],
            [
                'customer_name' => 'Hem Kumar',
                'car_model' => 'Tata Motors Owner',
                'content' => 'Good experience in Tata Motors vertical like safety and features, as well as genuine service and maintenance material used by BR Tata.',
                'rating' => 5,
                'sort_order' => 3,
            ],
        ];

        foreach ($testimonials as $t) {
            Testimonial::updateOrCreate(['customer_name' => $t['customer_name']], $t + ['is_active' => true]);
        }

        $homeFaqs = [
            ['General Queries', 'What services does BR Tata Dealership offer?', 'We offer a complete range of services, including Tata car sales, test drives, financing options, insurance, vehicle servicing, spare parts, and extended warranty solutions.', 1],
            ['General Queries', 'Where is BR Tata located?', 'Our dealership showroom is located in Lucknow at Crescent Mall & Heights, Sushant Golf City. You can visit our showroom or contact us for directions and assistance.', 2],
            ['General Queries', 'What are your showroom timings?', 'Our showroom operates from 10 AM to 7 PM seven days a week. Service center timings are 9:30 AM to 6:30 PM.', 3],
            ['Sales & Booking', 'How can I book a Tata car at BR Tata?', 'You can book a Tata car online by submitting a quote request or visiting our showroom for an in-person experience. Our sales representatives will guide you through the process.', 4],
            ['Sales & Booking', 'Can I schedule a test drive before purchasing?', 'Yes! You can schedule a test drive online or by calling our dealership. Our team will arrange a convenient slot for you.', 5],
            ['Sales & Booking', 'Do you offer exchange services for old cars?', 'Yes, we offer car exchange services where you can trade in your old vehicle for a new Tata car. Our experts will evaluate your car and offer the best resale value.', 6],
            ['Financing & Insurance', 'What financing options are available?', 'We provide easy car loan options through various banks and financial institutions with flexible EMI plans.', 7],
            ['Financing & Insurance', 'Can I get my Tata car insured at BR Tata?', 'Yes, we offer comprehensive car insurance plans with hassle-free claims and renewals.', 8],
            ['Service & Maintenance', 'How do I book a service appointment?', 'You can book a service appointment through our website service page, by calling us, or by visiting our Charbagh service center directly.', 9],
            ['Service & Maintenance', 'What is included in a periodic service?', 'A periodic service includes a general check-up, oil change, brake inspection, battery check, wheel alignment, and other necessary maintenance tasks.', 10],
        ];

        foreach ($homeFaqs as [$category, $q, $a, $order]) {
            Faq::updateOrCreate(
                ['page' => 'home', 'question' => $q],
                ['category' => $category, 'answer' => $a, 'sort_order' => $order, 'is_active' => true]
            );
        }

        $serviceFaqs = [
            ['Service Center Queries', 'What types of services are offered at BR Tata Service Center?', 'We offer a wide range of services including mechanical repair, body paint, tyre and battery care, general servicing, use of Tata Genuine Parts, pick-up & drop facility, and 24x7 roadside assistance.', 1],
            ['Service Center Queries', 'How do I book a service appointment?', 'You can book a service easily through our website, call us directly, or WhatsApp us. Choose your preferred time and service, and we will take care of the rest.', 2],
            ['Service Center Queries', 'Is the pick-up and drop facility available for all customers?', 'Yes, our pick-up and drop service is available for all customers within city limits. Just mention it while booking your service and our team will coordinate accordingly.', 3],
            ['Service Center Queries', 'Are only Tata Genuine Parts used during repairs?', 'Absolutely. We strictly use Tata Motors Genuine Parts to ensure the best quality, safety, and performance of your vehicle.', 4],
            ['Service Center Queries', 'Do you offer periodic maintenance services?', "Yes, we provide regular periodic maintenance as per Tata's service schedule to keep your car in top condition and ensure longevity.", 5],
            ['Service Details & Location', 'What is the turnaround time for servicing?', 'Turnaround time depends on the type of service. General servicing is usually completed within a day, while major repairs might take longer. Our team will always keep you updated.', 6],
            ['Service Details & Location', 'Can I get a cost estimate before the service?', 'Yes, our advisors will share a detailed cost estimate after inspecting the vehicle and before beginning the work.', 7],
            ['Service Details & Location', 'Operating Hours', 'Operating hours of BR Tata workshop is 09:30 AM till 06:30 PM, Monday to Sunday.', 8],
            ['Service Details & Location', 'Is roadside assistance available through BR Tata?', 'Yes, we provide roadside assistance for Tata vehicles. You can call our helpline for towing, jumpstart, or emergency support.', 9],
            ['Service Details & Location', 'Where is BR Tata Service Center located?', 'We are located in Charbagh, Lucknow – next to Ravindralaya (Opposite Railway Station, Cash and Pay Colony).', 10],
        ];

        foreach ($serviceFaqs as [$category, $q, $a, $order]) {
            Faq::updateOrCreate(
                ['page' => 'service', 'question' => $q],
                ['category' => $category, 'answer' => $a, 'sort_order' => $order, 'is_active' => true]
            );
        }
    }
}
