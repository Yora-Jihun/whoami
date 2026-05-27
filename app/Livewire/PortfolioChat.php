<?php

namespace App\Livewire;

use Livewire\Component;

class PortfolioChat extends Component
{
    public bool $isOpen = false;
    public string $message = '';
    public array $messages = [];
    public bool $isTyping = false;

    protected $rules = [
        'message' => 'required|string|min:1|max:500',
    ];

    public function toggle(): void
    {
        $this->isOpen = ! $this->isOpen;
    }

    public function sendMessage(): void
    {
        $this->validate();

        $userMsg = trim($this->message);

        $this->messages[] = [
            'text'   => $userMsg,
            'sender' => 'user',
            'time'   => now()->format('H:i'),
        ];

        $this->message = '';
        $this->isTyping = true;

        $this->botReply();
    }

    public function botReply(): void
    {
        $lastMsg = strtolower(trim(
            $this->messages[array_key_last($this->messages)]['text'] ?? ''
        ));

        $replies = [
            'hi'    => "Hey there! 👋 Welcome to my portfolio. How can I help you today?",
            'hello' => "Hello! I'm the portfolio assistant. Feel free to ask about my work, experience, or projects!",
        ];

        $botResponse = $replies[$lastMsg]
            ?? "Thanks for your message! 😊 I'm still learning — for now, try saying 'hi' or 'hello'.";

        $this->isTyping = false;

        $this->messages[] = [
            'text'   => $botResponse,
            'sender' => 'bot',
            'time'   => now()->format('H:i'),
        ];
    }

    public function render()
    {
        return view('livewire.portfolio-chat');
    }
}