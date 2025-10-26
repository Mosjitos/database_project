<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        // 🔒 ปิด foreign key checks ชั่วคราว
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Product::truncate(); // ล้างข้อมูลเก่า
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ✅ ข้อมูลสินค้าใหม่ 10 เกม
        $products = [
            [
                'name' => 'Minecraft',
                'description' => 'Minecraft is a sandbox survival game where creativity and adventure meet. Explore infinite worlds, build massive structures, gather resources, and survive against the elements. Whether you want to construct your dream castle, automate redstone contraptions, or venture deep into the Nether, Minecraft offers limitless imagination and multiplayer experiences across all platforms.',
                'price' => 899,
                'platform' => 'PC',
                'image_url' => 'img/minecraft.png',
                'stock' => 120,
                'discount_id' => 2, // 20% off
            ],
            [
                'name' => 'Voyagers of Nera',
                'description' => 'Voyagers of Nera takes players on an epic journey across a mysterious ocean world filled with ancient secrets, mystical islands, and a living ecosystem that responds to every choice you make. Build your crew, customize your ship, and forge your destiny as you navigate treacherous waters where every decision matters.',
                'price' => 1499,
                'platform' => 'PC',
                'image_url' => 'img/voyagers_of_nera.png',
                'stock' => 70,
                'discount_id' => 1, // 10% off
            ],
            [
                'name' => 'Coral Island',
                'description' => 'Coral Island is a vibrant farming simulation game where players can grow crops, raise animals, and befriend townsfolk on a beautiful tropical island. With a focus on sustainability and ocean restoration, you can dive underwater to clean coral reefs, decorate your farm, and build lasting relationships with over 20 unique villagers.',
                'price' => 1199,
                'platform' => 'PC',
                'image_url' => 'img/coral_island.png',
                'stock' => 85,
                'discount_id' => 3, // 35% off
            ],
            [
                'name' => 'Among Us',
                'description' => 'Among Us is an online multiplayer game of teamwork and betrayal. Work together with other crewmates to complete spaceship maintenance tasks—but beware! One or more impostors lurk among you, sabotaging the mission and eliminating crew members. Use deduction, deception, and teamwork to survive or succeed in chaos.',
                'price' => 129,
                'platform' => 'PC',
                'image_url' => 'img/amongus.png',
                'stock' => 200,
                'discount_id' => null,
            ],
            [
                'name' => 'Hollow Knight: Silksong',
                'description' => 'Hollow Knight: Silksong is a beautifully crafted action-adventure platformer set in a haunted, insect-filled world. Play as Hornet, princess-protector of Hallownest, as she journeys through a new kingdom ruled by silk and song. The game features challenging combat, precise movement, and breathtaking hand-drawn environments.',
                'price' => 899,
                'platform' => 'PC',
                'image_url' => 'img/hollow_knight_silksong.png',
                'stock' => 100,
                'discount_id' => 2,
            ],
            [
                'name' => 'SILENT HILL f',
                'description' => 'SILENT HILL f reimagines the legendary horror franchise with an unsettling blend of psychological tension and Japanese folklore. Set in 1960s Japan, players uncover the origins of Silent Hill’s haunting myths as reality twists into grotesque nightmares. Beautiful yet terrifying, this chapter explores human fears of decay and obsession.',
                'price' => 1805,
                'platform' => 'Xbox/PC (WW)',
                'image_url' => 'img/silent_hill_f.png',
                'stock' => 60,
                'discount_id' => 4, // 50% off
            ],
            [
                'name' => 'Stardew Valley',
                'description' => 'Stardew Valley is a relaxing farming RPG where you inherit your grandfather’s old farm and restore it to glory. Plant crops, fish, mine, and form relationships with townspeople. Featuring seasons, festivals, and co-op multiplayer, Stardew Valley captures the joy of rural life with charming pixel art and endless possibilities.',
                'price' => 499,
                'platform' => 'PC',
                'image_url' => 'img/stardew_valley.png',
                'stock' => 150,
                'discount_id' => 1,
            ],
            [
                'name' => 'Planet Coaster',
                'description' => 'Planet Coaster is the ultimate theme park simulation where creativity meets management. Build breathtaking roller coasters, design unique park layouts, and make your guests happy with food, fun, and attractions. With detailed terrain tools and an active community workshop, every park you create is a masterpiece of imagination.',
                'price' => 999,
                'platform' => 'PC',
                'image_url' => 'img/planet_coaster.png',
                'stock' => 110,
                'discount_id' => 3,
            ],
            [
                'name' => 'Planet Zoo',
                'description' => 'Planet Zoo is a zoo management simulation from the creators of Planet Coaster. Build detailed habitats, care for authentic animals with unique personalities, and manage your zoo’s economy and conservation efforts. Create a world where wildlife thrives and visitors leave in awe of nature’s beauty.',
                'price' => 1099,
                'platform' => 'PC',
                'image_url' => 'img/planet_zoo.png',
                'stock' => 90,
                'discount_id' => 2,
            ],
            [
                'name' => 'Warhammer 40,000: Space Marine 2',
                'description' => 'Warhammer 40,000: Space Marine 2 continues the legendary saga of humanity’s most fearless warriors. Step into the power armor of a Space Marine and battle the relentless Tyranid swarm across devastated worlds. With brutal melee combat, stunning visuals, and an epic campaign, it’s the ultimate power fantasy for fans of the 41st millennium.',
                'price' => 1899,
                'platform' => 'PC/PS5/Xbox Series X',
                'image_url' => 'img/warhammer.png',
                'stock' => 80,
                'discount_id' => null,
            ],
        ];

        // 🧩 เพิ่มข้อมูลทั้งหมดลงฐานข้อมูล
        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
