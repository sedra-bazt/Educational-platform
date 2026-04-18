<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AssignmentGraded extends Notification implements ShouldQueue
{
    use Queueable;
    protected $assignment;
    protected $grade;
    protected $feedback;
    /**
     * Create a new notification instance.
     */
    public function __construct($assignment, $grade, $feedback)
    {
        $this->assignment = $assignment;
        $this->grade = $grade;
        $this->feedback = $feedback;
    }
    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database','mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
        ->subject('Assignment Graded')
        ->line("Your assignment '{$this->assignment->title}' has been graded.")
        ->line("Grade: {$this->grade}")
        ->line("Feedback: {$this->feedback}")
        ->action('View Assignment', url('/assignments/' . $this->assignment->id));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message'   => "this assignment '{$this->assignment->title}' has been graded.",
            'grade'     => $this->grade,
            'feedback'  => $this->feedback,
            'assignment_id' => $this->assignment->id,
        ];
    }
}
