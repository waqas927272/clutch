<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Chat>
 */
class ChatFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = Carbon::now()->subDays(30);
        $endDate = Carbon::now();


        $u = User::inRandomOrder()->paginate(2);
        $u1 = $u[0]->id;
        $u2 = $u[1]->id;

        $dummyChats = [
            "Hey, how's your day going?", "Have you heard about the new restaurant downtown?", "I'm thinking of going to the beach this weekend. Want to join?", "Did you catch the latest episode of that TV show?", "What's your favorite type of cuisine?", "Did you know that honey never spoils?", "Have you traveled anywhere interesting recently?", "How do you stay motivated when working from home?", "What's your go-to workout routine?", "I heard that reading before bed improves sleep quality.", "Do you believe in aliens?", "Did you know that the Eiffel Tower can grow taller in the summer?", "What's your favorite hobby?", "Have you tried the new coffee shop on the corner?", "What's the best book you've read this year?", "Did you watch the meteor shower last night?", "Do you have any tips for staying organized?", "Did you see the news about the upcoming concert?", "What's the most adventurous thing you've done?", "I'm thinking of starting a new workout routine. Any suggestions?", "Did you know that elephants can recognize themselves in mirrors?", "Have you ever been skydiving?", "What's the last movie that made you cry?", "I'm considering adopting a pet. Any advice?", "Did you hear about the new art exhibit at the museum?", "What's your favorite way to unwind after a long day?", "Do you prefer coffee or tea?", "Did you know that the Great Wall of China is not visible from space with the naked eye?", "What's the most interesting place you've visited?", "I'm trying to learn a new language. Any tips?", "Have you ever seen the Northern Lights?", "What's the best piece of advice you've ever received?", "Did you catch the sunrise this morning?", "Do you enjoy cooking? What's your signature dish?", "I read that laughter is good for your health. What makes you laugh?", "What's the most beautiful natural landscape you've seen?", "Have you tried any new recipes lately?", "Did you hear about the new technology conference next month?", "What's your favorite type of music?", "I'm planning a road trip. Any recommendations for places to visit?", "Did you know that honeybees can recognize human faces?", "What's your opinion on social media's impact on society?", "Have you ever attended a live sports event?", "What's the most memorable concert you've been to?", "Did you see the recent documentary about climate change?", "What's your favorite way to celebrate birthdays?", "I heard that learning a musical instrument can improve cognitive abilities. Do you play any instruments?", "Do you believe in luck or hard work?", "What's the last thing that inspired you?",
        ];


        return [
            'sender_id' => $u1,
            'receiver_id' => $u2,
            'text' => fake()->randomElement($dummyChats),
            'status' => 'seen',
            'created_at' => fake()->dateTimeBetween($startDate, $endDate),
        ];
    }
}
