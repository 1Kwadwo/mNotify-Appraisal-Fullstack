<?php

namespace Database\Factories;

use App\Models\EmailLog;
use App\Models\User;
use App\Models\Appraisal;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmailLogFactory extends Factory
{
    protected $model = EmailLog::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'appraisal_id' => Appraisal::factory(),
            'notification_type' => $this->faker->randomElement([
                'AppraisalSubmittedNotification',
                'ManagerReviewRequiredNotification',
                'HRReviewRequiredNotification',
                'CEOReviewRequiredNotification',
                'AppraisalCompletedNotification',
                'AppraisalReminderNotification'
            ]),
            'email_address' => $this->faker->safeEmail(),
            'status' => $this->faker->randomElement(['pending', 'sent', 'delivered', 'failed']),
            'sent_at' => $this->faker->optional()->dateTimeBetween('-1 week', 'now'),
            'delivered_at' => $this->faker->optional()->dateTimeBetween('-1 week', 'now'),
            'failed_at' => $this->faker->optional()->dateTimeBetween('-1 week', 'now'),
            'error_message' => $this->faker->optional()->sentence(),
            'retry_count' => $this->faker->numberBetween(0, 3),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
            'sent_at' => null,
            'delivered_at' => null,
            'failed_at' => null,
        ]);
    }

    public function sent(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'sent',
            'sent_at' => $this->faker->dateTimeBetween('-1 week', 'now'),
            'delivered_at' => null,
            'failed_at' => null,
        ]);
    }

    public function delivered(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'delivered',
            'sent_at' => $this->faker->dateTimeBetween('-1 week', '-1 hour'),
            'delivered_at' => $this->faker->dateTimeBetween('-1 hour', 'now'),
            'failed_at' => null,
        ]);
    }

    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'failed',
            'sent_at' => null,
            'delivered_at' => null,
            'failed_at' => $this->faker->dateTimeBetween('-1 week', 'now'),
            'error_message' => $this->faker->sentence(),
            'retry_count' => $this->faker->numberBetween(1, 3),
        ]);
    }
}