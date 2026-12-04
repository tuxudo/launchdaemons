<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Launchdaemons_model::class, function (Faker\Generator $faker) {
    $daemons = [
        [
            'label' => 'com.apple.softwareupdated',
            'path' => '/System/Library/LaunchDaemons/com.apple.softwareupdated.plist',
            'program' => '/System/Library/PrivateFrameworks/SoftwareUpdate.framework/Support/softwareupdated',
            'runatload' => 1,
            'keepalive' => 1,
            'ondemand' => 0,
            'interval' => 0,
        ],
        [
            'label' => 'com.google.Chrome.framework.ActionExtension',
            'path' => '/Library/LaunchAgents/com.google.keystone.agent.plist',
            'program' => '/Library/Google/GoogleSoftwareUpdate/GoogleSoftwareUpdate.bundle/Contents/Resources/GoogleSoftwareUpdateAgent.app/Contents/MacOS/GoogleSoftwareUpdateAgent',
            'runatload' => 1,
            'keepalive' => 0,
            'ondemand' => 1,
            'interval' => 3600,
        ],
        [
            'label' => 'com.microsoft.autoupdate.helper',
            'path' => '/Library/LaunchDaemons/com.microsoft.autoupdate.helper.plist',
            'program' => '/Library/PrivilegedHelperTools/com.microsoft.autoupdate.helper',
            'runatload' => 1,
            'keepalive' => 0,
            'ondemand' => 0,
            'interval' => 0,
        ],
        [
            'label' => 'com.apple.mDNSResponder',
            'path' => '/System/Library/LaunchDaemons/com.apple.mDNSResponder.plist',
            'program' => '/usr/sbin/mDNSResponder',
            'runatload' => 1,
            'keepalive' => 1,
            'ondemand' => 0,
            'interval' => 0,
        ],
        [
            'label' => 'com.apple.screensaver.agent',
            'path' => '/System/Library/LaunchAgents/com.apple.screensaver.agent.plist',
            'program' => '/System/Library/CoreServices/ScreenSaverEngine.app/Contents/MacOS/ScreenSaverEngine',
            'runatload' => 0,
            'keepalive' => 0,
            'ondemand' => 1,
            'interval' => 0,
        ],
    ];
    $d = $faker->randomElement($daemons);

    return [
        'label' => $d['label'],
        'path' => $d['path'],
        'disabled' => $faker->boolean(10) ? 1 : 0,
        'ondemand' => $d['ondemand'],
        'runatload' => $d['runatload'],
        'program' => $d['program'],
        'startonmount' => 0,
        'startinterval' => $d['interval'],
        'keepalive' => $d['keepalive'],
        'daemon_json' => json_encode([
            'Label' => $d['label'],
            'Program' => $d['program'],
            'RunAtLoad' => (bool) $d['runatload'],
            'KeepAlive' => (bool) $d['keepalive'],
        ]),
    ];
});
