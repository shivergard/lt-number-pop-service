<?php

namespace App\Services\NumberStack;

use App\Interfaces\NumberStackFactoryInterface;

class NumberStackService {
    public function __construct(
        private NumberStackFactoryInterface $factory,
        private NumberToTextService $numberToText
    ) {

    }

    public function push(int $number): array
    {
        $channel = $this->factory->resolve();
        $channel->push($number);

        return ['channel_name' => $channel->name()];
    }

    public function pop(string $lang = 'en'): array {
        $channel = $this->factory->resolve();
        $value = $channel->pop();

        if ($value === null) {
            return [
                'value' => null,
                'text' => null,
                'channel_name' => $channel->name()
            ];
        }
        
        $text = "";

        switch ($lang) {
            case 'lv':
                $text = $this->numberToText->toLatvian($value);
                break;
            default:
                $text = $this->numberToText->toEnglish($value);
                break;
        }

        return [
            'value' => $value,
            'text' => $text,
            'channel_name' => $channel->name()
        ];
    }
}