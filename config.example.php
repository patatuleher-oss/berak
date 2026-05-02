<?php
return [
    'app' => [
        'name'        => 'OTPVerify',
        'url'         => 'https://otpverify.example.com',
        'env'         => 'production',
        'debug'       => false,
        'timezone'    => 'UTC',
        'session_key' => 'otpv_sess',
    ],
    'db' => [
        'host'    => '127.0.0.1',
        'port'    => 3306,
        'name'    => 'otpverify',
        'user'    => 'otpverify',
        'pass'    => '',
        'charset' => 'utf8mb4',
    ],
    'redis' => [
        'enabled' => false,
        'host'    => '127.0.0.1',
        'port'    => 6379,
        'prefix'  => 'otpv:',
    ],
    'security' => [
        'pepper'        => 'CHANGE_ME_RANDOM_SECRET_PEPPER_64',
        'csrf_secret'   => 'CHANGE_ME_RANDOM_CSRF_64',
        'cookie_secure' => true,
        'cookie_samesite' => 'Lax',
    ],
    'rampex' => [
        'api_key'        => 'rpx_nypfqd_533966acf7dba7820b3802945a2b9191026a3b55d45ce5a2a17a0fb845ae4b78',
        'webhook_secret' => 'cad888574edf55db1ee57e3cc3400b37',
        'base_url'       => 'https://api.rampex.io',
    ],
    'providers_default_keys' => [
        'otpcepat'   => 'cb79af55d25f98289d208f26e0091028',
        'ditznesia'  => '52d4b06de715076986cf0a1f6ace9c5f',
        'otpku'      => 'a076712ac946d6f47b6163c960ad5d85ef45fdfdeb9e765c1662837fd827750b',
        'herosms'    => 'd7B867e0c88fe310717def7B1928c944',
        'fivesim'    => 'eyJhbGciOiJSUzUxMiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE4MDgxMDE5MzEsImlhdCI6MTc3NjU2NTkzMSwicmF5IjoiZGVmZDE0NDYzYjQ5NDJhM2RlOTc4ZTY4YmJlNzMxYWUiLCJzdWIiOjM5ODQ5MjB9.tyzV2Lt5dap7MAzY9buo_ay0fVvLNzsFJ1Y-6F_Xw6cuYNXR4U-J9O8MUxD2z1SruzX-ARH3aiMZBGRhPk4cLnq5xJgQ6bAURhmGc_VnUE9PRdA0sM8wNIjTk-BZMhm_kYebSd91W5kF_rXmgkvsvHftuN4NyelJuKkH1UXfHuomtal2v_2Q0aA45G4KvIcydbydF6VsXH24EPOyiiUeCLRoRdouvpumctYdhzKnL2PfPdB6v3bPC8M2bwNka7N3zyQFsBqAO-Xc6N0nd12advKekgZ3gg1JxyTEZaWbhDX2OMECxcsjcyxGBmO2CLauUK7BYNyZonMrNZFLNpnKfA',
    ],
    'install_token' => 'CHANGE_ME_INSTALL_TOKEN',
];
