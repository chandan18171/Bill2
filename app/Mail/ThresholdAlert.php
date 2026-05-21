<?php

namespace App\Mail; // Define the namespace for the mailable

use Illuminate\Bus\Queueable; // Import Queueable trait (not used but standard)
use Illuminate\Mail\Mailable; // Import the base Mailable class
use Illuminate\Queue\SerializesModels; // Import SerializesModels trait for model handling

class ThresholdAlert extends Mailable // Define our custom mailable class
{
    use Queueable, SerializesModels; // Use standard Laravel mail traits

    public $user; // Public property to store user data
    public $type; // Public property to store type (water or electricity)
    public $current_usage; // Public property to store current consumption value
    public $limit; // Public property for the user-set limit

    /**
     * Create a new message instance.
     */
    public function __construct($user, $type, $current_usage, $limit) // Constructor method
    {
        $this->user = $user; // Assign user to property
        $this->type = $type; // Assign type to property
        $this->current_usage = $current_usage; // Assign current usage to property
        $this->limit = $limit; // Assign limit to property
    }

    /**
     * Build the message.
     */
    public function build() // Method to construct the email
    {
        return $this->subject('Alert: Consumption Threshold Exceeded') // Set the email subject
                    ->view('emails.threshold_alert'); // Use our specific blade view for the email body
    }
}
