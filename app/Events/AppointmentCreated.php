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

class AppointmentCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $appointment;

    public function __construct(Appointment $appointment)
    {
        $this->appointment = $appointment;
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
            'service_name' => $this->appointment->service->name ?? null,
            'scheduled_at' => $this->appointment->scheduled_at,
            'status' => $this->appointment->status,
            'created_at' => $this->appointment->created_at,
            'message' => 'نوبت جدید ایجاد شد'
        ];
    }

    public function broadcastAs(): string
    {
        return 'appointment.created';
    }
}
