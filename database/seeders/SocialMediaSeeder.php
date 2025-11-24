<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Follow;
use App\Models\Like;
use App\Models\Post;
use App\Models\Story;
use App\Models\User;
use Illuminate\Database\Seeder;

class SocialMediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing users or create some sample ones
        $users = User::take(10)->get();

        if ($users->count() < 5) {
            // Create sample users if not enough exist
            for ($i = 1; $i <= 5; $i++) {
                User::create([
                    'name' => "Alumni User $i",
                    'email' => "alumni$i@saa.edu",
                    'email_verified_at' => now(),
                    'password' => bcrypt('password'),
                    'user_type' => ['Alumni', 'Student', 'Faculty'][rand(0, 2)],
                    'location' => ['Bangalore', 'Hyderabad', 'Mumbai', 'Delhi', 'Pune'][rand(0, 4)],
                    'headline' => 'Passionate about technology and innovation',
                    'followers_count' => rand(50, 500),
                    'following_count' => rand(20, 200),
                    'posts_count' => rand(5, 50),
                    'is_verified' => rand(0, 1),
                ]);
            }
            $users = User::take(10)->get();
        }

        // Create sample posts with engagement
        $postContents = [
            'Just completed my certification in Machine Learning! Excited to apply these skills in real-world projects. 🚀',
            'Looking back at my college days at SAA. Those late-night coding sessions really paid off! #AlumniLife',
            'Proud to announce that our startup just got funded! Dreams do come true with persistence. 💪',
            "Mentoring junior students today. It's amazing to see their enthusiasm and fresh perspectives! #Mentorship",
            'Tech conference was incredible! The future of AI is brighter than ever. Who else attended? #TechTalk',
            'Throwback to college fest 2020! Missing those days with friends. #SAA #CollegeDays',
            'Just published my article on distributed systems. Check it out and let me know your thoughts! 📚',
            'Weekend hackathon was a blast! Built an amazing project with fellow alumni. #Hackathon #Innovation',
            'Career transition update: From developer to product manager. The journey has been incredible! 🎯',
            'Alumni meetup was fantastic! Great to reconnect with batchmates after years. #AlumniMeetup',
        ];

        foreach ($users as $user) {
            // Create 2-5 posts per user
            $postCount = rand(2, 5);
            for ($j = 0; $j < $postCount; $j++) {
                $post = Post::create([
                    'user_id' => $user->id,
                    'content' => $postContents[rand(0, count($postContents) - 1)],
                    'media_url' => null,
                    'media_type' => null,
                    'visibility' => ['public', 'friends', 'private'][rand(0, 2)],
                    'likes_count' => rand(5, 100),
                    'comments_count' => rand(0, 20),
                    'shares_count' => rand(0, 10),
                    'created_at' => now()->subDays(rand(1, 30))->subHours(rand(1, 23)),
                ]);

                // Create likes for this post
                $likers = $users->random(rand(1, 8));
                foreach ($likers as $liker) {
                    Like::create([
                        'user_id' => $liker->id,
                        'likeable_type' => 'App\Models\Post',
                        'likeable_id' => $post->id,
                    ]);
                }

                // Create comments for this post
                $commentCount = rand(0, 5);
                $commentTexts = [
                    'Congratulations! Well deserved! 🎉',
                    'This is inspiring! Thanks for sharing.',
                    'Great achievement! Keep it up! 👏',
                    'Amazing work! Looking forward to more updates.',
                    'This resonates with my experience too!',
                    'Fantastic! Wish you all the best! 🚀',
                    'Really insightful post. Thanks!',
                    'Proud of you! Keep inspiring others! ✨',
                ];

                for ($k = 0; $k < $commentCount; $k++) {
                    Comment::create([
                        'user_id' => $users->random()->id,
                        'post_id' => $post->id,
                        'content' => $commentTexts[rand(0, count($commentTexts) - 1)],
                        'likes_count' => rand(0, 10),
                    ]);
                }
            }
        }

        // Create follow relationships
        foreach ($users as $user) {
            $following = $users->where('id', '!=', $user->id)->random(rand(3, 8));
            foreach ($following as $followUser) {
                Follow::firstOrCreate([
                    'follower_id' => $user->id,
                    'following_id' => $followUser->id,
                ]);
            }
        }

        // Create sample stories
        $storyTexts = [
            'Working on exciting new features! 💻',
            'Coffee break with the team ☕',
            'Beautiful sunset from office! 🌅',
            'Learning never stops! 📚',
            'Team lunch celebration! 🍽️',
        ];

        foreach ($users->take(6) as $user) {
            Story::create([
                'user_id' => $user->id,
                'media_url' => 'https://images.unsplash.com/photo-1557804506-669a67965ba0?w=400&h=600&fit=crop',
                'media_type' => 'image',
                'caption' => $storyTexts[rand(0, count($storyTexts) - 1)],
                'views_count' => rand(20, 200),
                'expires_at' => now()->addHours(24),
            ]);
        }

        // Update user stats based on actual data
        foreach ($users as $user) {
            $user->update([
                'posts_count' => $user->posts()->count(),
                'followers_count' => $user->followers()->count(),
                'following_count' => $user->following()->count(),
            ]);
        }

        $this->command->info('Social media data seeded successfully!');
        $this->command->info('Created posts with likes, comments, follows, and stories');
    }
}
