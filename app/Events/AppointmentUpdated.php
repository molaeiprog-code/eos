<?php

namespace App\Events;

use App\Models\Appointment;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AppointmentUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $appointment;
    public $oldStatus;
    public $newStatus;

    public function __construct(Appointment $appointment, string $newStatus)
    {
        $this->appointment = $appointment;
        $this->oldStatus = $appointment->getOriginal('status');
        $this->newStatus = $newStatus;
    }

    public function broadcastOn(): array
    {
        $channels = [
            new PrivateChannel('appointments'),
            new PrivateChannel("technician.{$this->appointment->technician_id}.appointments"),
        ];

        if ($this->appointment->customer_id) {
            $channels[] = new PrivateChannel("customer.{$this->appointment->customer_id}.appointments");
        }

        return $channels;
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->appointment->id,
            'customer_id' => $this->appointment->customer_id,
            'technician_id' => $this->appointment->technician_id,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
            'scheduled_at' => $this->appointment->scheduled_at,
            'updated_at' => $this->appointment->updated_at,
            'message' => $this->getStatusChangeMessage()
        ];
    }

    public function broadcastAs(): string
    {
        return 'appointment.updated';
    }

    private function getStatusChangeMessage(): string
    {
        $statusLabels = [
            'pending' => 'در انتظار تایید',
            'confirmed' => 'تایید شده',
            'in_progress' => 'در حال انجام',
            'completed' => 'تکمیل شده',
            'cancelled' => 'لغو شده'
        ];

        $oldLabel = $statusLabels[$this->oldStatus] ?? $this->oldStatus;
        $newLabel = $statusLabels[$this->newStatus] ?? $this->newStatus;

        return "وضعیت نوبت از {$oldLabel} به {$newLabel} تغییر یافت";
    }
}
