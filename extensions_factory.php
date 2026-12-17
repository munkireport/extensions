<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Extensions_model::class, function (Faker\Generator $faker) {
    $exts = [
        [
            'name' => 'EndpointSecurityExtension',
            'bundle_id' => 'com.apple.EndpointSecurityExtension',
            'developer' => 'Apple Inc.',
            'teamid' => 'APPLESOFTWARE',
            'executable' => 'EndpointSecurityExtension',
            'categories' => 'Endpoint Security',
            'path' => '/System/Library/Extensions/EndpointSecurity.kext',
        ],
        [
            'name' => 'IOUSBHostFamily',
            'bundle_id' => 'com.apple.driver.usb.IOUSBHostFamily',
            'developer' => 'Apple Inc.',
            'teamid' => 'APPLESOFTWARE',
            'executable' => 'IOUSBHostFamily',
            'categories' => 'DriverKit',
            'path' => '/System/Library/DriverExtensions/IOUSBHostFamily.dext',
        ],
        [
            'name' => 'CrowdStrike Falcon',
            'bundle_id' => 'com.crowdstrike.falcon.Agent',
            'developer' => 'CrowdStrike, Inc.',
            'teamid' => 'X9E956P446',
            'executable' => 'falcon',
            'categories' => 'Endpoint Security',
            'path' => '/Library/SystemExtensions/com.crowdstrike.falcon.Agent.systemextension',
        ],
        [
            'name' => 'Microsoft Defender',
            'bundle_id' => 'com.microsoft.wdav.epsext',
            'developer' => 'Microsoft Corporation',
            'teamid' => 'UBF8T346G9',
            'executable' => 'wdav',
            'categories' => 'Endpoint Security',
            'path' => '/Library/SystemExtensions/com.microsoft.wdav.epsext.systemextension',
        ],
    ];
    $e = $faker->randomElement($exts);

    return [
        'name' => $e['name'],
        'bundle_id' => $e['bundle_id'],
        'version' => $faker->numerify('#.#.#'),
        'path' => $e['path'],
        'developer' => $e['developer'],
        'teamid' => $e['teamid'],
        'executable' => $e['executable'],
        'boot_uuid' => $faker->uuid(),
        'developer_mode' => 0,
        'extension_policies' => json_encode(['UserApproved' => true]),
        'state' => $faker->randomElement(['activated_enabled', 'activated_enabled', 'activated_waiting_for_user']),
        'categories' => $e['categories'],
    ];
});
