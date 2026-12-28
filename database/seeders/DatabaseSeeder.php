<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the database with 3 categories and 8 events.
     */
    public function run(): void
    {
        $sports = Category::create(['name' => 'Sports']);
        $workshops = Category::create(['name' => 'Workshops']);
        $culture = Category::create(['name' => 'Culture']);

        $sports->events()->create([
            'title' => 'Table Tennis Tournament',
            'description' => 'A knockout table tennis competition open to all students. Bring your own racket if you have one.',
            'location' => 'Gaming Hall',
            'event_date' => today()->addDays(5),
            'seats' => 32,
        ]);

        $sports->events()->create([
            'title' => 'EA FC Tournament',
            'description' => 'One-on-one EA FC matches on console. Play through the groups to reach the final.',
            'location' => 'Gaming Hall',
            'event_date' => today()->addDays(19),
            'seats' => 32,
        ]);

        $sports->events()->create([
            'title' => 'Chess Championship',
            'description' => 'A rapid chess championship for beginners and experienced players. Boards are provided.',
            'location' => 'Main Hall',
            'event_date' => today()->addDays(40),
            'seats' => 40,
        ]);

        $workshops->events()->create([
            'title' => 'Intro to Cybersecurity',
            'description' => 'Learn how common attacks work and how to protect your accounts and devices.',
            'location' => 'Room 12',
            'event_date' => today()->addDays(9),
            'seats' => 30,
        ]);

        $workshops->events()->create([
            'title' => 'Git and GitHub for Beginners',
            'description' => 'A hands-on session on commits, branches and pushing your first project to GitHub.',
            'location' => 'Room 15',
            'event_date' => today()->addDays(14),
            'seats' => 25,
        ]);

        $workshops->events()->create([
            'title' => 'CV and Interview Skills',
            'description' => 'Practical advice on writing a clear CV and answering common interview questions.',
            'location' => 'Room 22',
            'event_date' => today()->addDays(27),
            'seats' => 40,
        ]);

        $culture->events()->create([
            'title' => 'Libyan Heritage Day',
            'description' => "A celebration of Libyan culture with traditional food, clothing and music.\nEveryone is welcome.",
            'location' => 'Main Hall',
            'event_date' => today()->addDays(33),
            'seats' => 200,
        ]);

        $culture->events()->create([
            'title' => 'Student Startup Showcase',
            'description' => 'Student teams present their startup ideas and answer questions from visitors.',
            'location' => 'Promising Libya Hall',
            'event_date' => today()->addDays(52),
            'seats' => 100,
        ]);
    }
}
