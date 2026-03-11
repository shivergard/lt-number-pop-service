<?php

namespace App\Services\NumberStack;

//interfaces
use App\Interfaces\NumberStackFactoryInterface;
use App\Interfaces\NumberStackInterface;

//services
use App\Services\NumberStack\CacheStack;
use App\Services\NumberStack\PostgresStack;
use App\Services\NumberStack\RabbitStack;

//exceptions
use RuntimeException;

class NumberStackFactory implements NumberStackFactoryInterface {

    public function __construct(
        private PostgresStack $pg,
        private RabbitStack $rabbit,
        private CacheStack $cache
    ) {

    }

    public function resolve(): NumberStackInterface {
        $channelMap = [
            'postgres' => $this->pg,
            'rabbit' => $this->rabbit,
            'cache' => $this->cache
        ];

        foreach (
            config(
                'stack.priority',
                [
                    'postgres',
                    'rabbit',
                    'cache'
                ]
            ) as $name
        ) {
            if (!isset($channelMap[$name])) {
                continue;
            }

            $channel = $channelMap[$name];
            if ($channel->isAvaliable()){
                return $channel;
            }
        }

        throw new RuntimeException("Storage unavaliable");
    }

}