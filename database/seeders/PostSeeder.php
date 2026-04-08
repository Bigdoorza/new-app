<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // ชุดข้อมูลของเทคโนโลยีเว็บและรายละเอียดที่สัมพันธ์กัน
        $webTechnologies = [
            [
                "title" => "Laravel",
                "content" =>
                    "Laravel is a web application framework with expressive, elegant syntax.",
            ],
            [
                "title" => "React",
                "content" =>
                    "React is a JavaScript library for building user interfaces.",
            ],
            [
                "title" => "Vue.js",
                "content" =>
                    "Vue.js is a progressive JavaScript framework for building user interfaces.",
            ],
            [
                "title" => "Angular",
                "content" =>
                    "Angular is a platform for building mobile and desktop web applications.",
            ],
            [
                "title" => "Django",
                "content" =>
                    "Django is a high-level Python Web framework that encourages rapid development.",
            ],
            [
                "title" => "Flask",
                "content" =>
                    "Flask is a micro web framework written in Python.",
            ],
            [
                "title" => "Node.js",
                "content" =>
                    'Node.js is a JavaScript runtime built on Chrome\'s V8 JavaScript engine.',
            ],
            [
                "title" => "Ruby on Rails",
                "content" =>
                    "Ruby on Rails is a server-side web application framework written in Ruby.",
            ],
        ];

        // ทำการสุ่มข้อมูลและใส่ลงในตาราง posts
        for ($i = 0; $i < 1000; $i++) {
            // สุ่มข้อมูลจากชุดข้อมูล webTechnologies
            $randomTechnology = $webTechnologies[array_rand($webTechnologies)];

            DB::table("posts")->insert([
                "title" => $randomTechnology["title"], // ได้ข้อมูล title ที่สัมพันธ์กัน
                "content" => $randomTechnology["content"], // ได้ข้อมูล content ที่สัมพันธ์กัน
                "posted_by" => "Admin", // หรือสุ่มผู้โพสต์ก็ได้
                "created_at" => now(),
                "updated_at" => now(),
            ]);
        }
    }
}
