<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Package;
use App\Models\Item;
use App\Models\Show;
use App\Models\Event;
use App\Models\Category;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    
    public function run(): void
    {
        
        User::updateOrCreate([
            'email' => 'admin@admin.com',
        ], [
            'name' => 'Admin',
            'phone_number' => '1234567890',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

       
        for ($i = 1; $i <= 10; $i++) {
            User::updateOrCreate([
                'email' => "user{$i}@example.com",
            ], [
                'name' => "User{$i}",
                'phone_number' => '090000000' . $i,
                'password' => bcrypt('password'),
                'role' => 'user',
            ]);
        }

        $categories = [
            ['Music', 1],
            ['Conference', 2],
            ['Workshop', 3],
            ['Festival', 4],
            ['Theatre', 5],
            ['Sports', 6],
            ['Other', 7],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate([
                'name' => $cat[0],
            ], [
                'priority' => $cat[1],
            ]);
        }

        
        $shows = [
            ['TomorrowLand', 200, 'Electronic music festival', 50000],
            ['Coachella', 180, 'Annual music and arts festival', 125000],
            ['Glastonbury', 150, 'Weekend-long performing-arts festival', 135000],
            ['Lollapalooza', 120, 'Multi-genre music festival', 100000],
            ['UltraMusic', 160, 'Electronic dance music festival', 70000],
            ['BurningMan', 140, 'Community and art event', 70000],
            ['Sundance', 90, 'Independent film festival', 15000],
            ['SXSW', 110, 'Interactive, film, and music festival', 75000],
            ['IsleOfWight', 100, 'Music festival in UK', 60000],
            ['RockInRio', 170, 'Large music festival in Rio', 90000],
        ];

        foreach ($shows as $s) {
            Package::updateOrCreate([
                'name' => $s[0],
            ], [
                'price' => $s[1],
                'description' => $s[2],
                'capacity' => $s[3],
            ]);
        }

        $sampleShows = [
            ['IndieNight', 45, 'Indie bands and artists', 2000, '2026-03-05'],
            ['JazzEvening', 60, 'Smooth jazz performances', 800, '2026-04-12'],
            ['TheatreFest', 30, 'Local theatre productions', 500, '2026-05-20'],
            ['ComedyShowcase', 25, 'Stand-up comedy night', 300, '2026-02-14'],
            ['FolkRoots', 40, 'Traditional folk music', 1000, '2026-06-01'],
            ['ElectronicPulse', 55, 'EDM and DJs', 4000, '2026-07-22'],
            ['ClassicalEvening', 70, 'Orchestral performances', 600, '2026-08-18'],
            ['ArtRock', 50, 'Progressive and art rock', 1200, '2026-09-09'],
            ['LatinFiesta', 65, 'Latin music celebration', 2500, '2026-10-11'],
            ['BluesRoots', 35, 'Blues legends tribute', 900, '2026-11-03'],
        ];

        foreach ($sampleShows as $s) {
            Show::updateOrCreate([
                'name' => $s[0],
            ], [
                'price' => $s[1],
                'description' => $s[2],
                'capacity' => $s[3],
                'show_date' => $s[4],
                'status' => 'Show',
            ]);
        }

        $sampleEvents = [
            ['TownHall Meeting', 0, 'Community town hall', 150, 'City Hall', '2026-02-01', '2026-02-01'],
            ['Theatre: Hamlet', 20, 'A performance of Hamlet', 200, 'Grand Theatre', '2026-03-10', '2026-03-10'],
            ['Conference: DevSummit', 120, 'Developers conference', 500, 'Expo Center', '2026-04-05', '2026-04-07'],
            ['Meetup: Startups', 10, 'Startup networking', 100, 'CoWork Hub', '2026-02-20', '2026-02-20'],
            ['Workshop: Pottery', 30, 'Hands-on pottery workshop', 25, 'Art Studio', '2026-05-12', '2026-05-12'],
            ['Seminar: Health', 15, 'Public health seminar', 120, 'Community Center', '2026-06-15', '2026-06-15'],
            ['Music Night', 25, 'Local bands night', 300, 'Open Air Stage', '2026-07-01', '2026-07-01'],
            ['Book Fair', 5, 'Annual book fair', 1000, 'Convention Hall', '2026-08-20', '2026-08-22'],
            ['Charity Gala', 80, 'Fundraising gala', 250, 'Hotel Ballroom', '2026-09-11', '2026-09-11'],
            ['Outdoor Market', 0, 'Local crafts market', 400, 'Riverside Park', '2026-10-02', '2026-10-02'],
        ];

        foreach ($sampleEvents as $e) {
            Event::updateOrCreate([
                'name' => $e[0],
            ], [
                'price' => $e[1],
                'description' => $e[2],
                'places_available' => $e[3],
                'location' => $e[4],
                'date_from' => $e[5],
                'date_to' => $e[6],
                'status' => 'Active',
            ]);
        }

      
        $items = [
            ['Alcohol', 20, 'Show'],
            ['Buffet', 15, 'Show'],
            ['VIP', 50, 'Show'],
            ['SoftDrink', 5, 'Show'],
            ['SnackPack', 8, 'Show'],
            ['Parking', 10, 'Show'],
            ['BackstagePass', 75, 'Show'],
            ['MerchBundle', 30, 'Show'],
            ['Camping', 25, 'Show'],
            ['FastTrack', 40, 'Show'],
        ];

        foreach ($items as $it) {
            Item::updateOrCreate([
                'name' => $it[0],
            ], [
                'rate' => $it[1],
                'status' => $it[2],
            ]);
        }
    }
}
