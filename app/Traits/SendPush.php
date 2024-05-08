<?php

namespace App\Traits;

use LaravelFCM\Facades\FCM;
use LaravelFCM\Message\OptionsBuilder;
use LaravelFCM\Message\PayloadDataBuilder;
use LaravelFCM\Message\PayloadNotificationBuilder;

trait SendPush
{
    public function sendPush($tokens, $options = [], $data = [])
    {
        $title = $data[0]['title'];
        try {
            $optionBuilder = new OptionsBuilder();
            $optionBuilder->setTimeToLive(60 * 20);
            if ($data !== null) {
                $dataBuilder = new PayloadDataBuilder();
                foreach ($data as $row) {
                    $dataBuilder->addData($row);
                }
                $data = $dataBuilder->build();
            }
            // $notificationBuilder = new PayloadNotificationBuilder($appName);
            $notificationBuilder = new PayloadNotificationBuilder($title);
            $notificationBuilder->setBody($options['body'])->setSound('default');
            $notification = $notificationBuilder->build();
            $downstreamResponse = FCM::sendTo($tokens, null, $notification, $data);
            return $downstreamResponse;
            // return $downstreamResponse->numberSuccess();
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
}
