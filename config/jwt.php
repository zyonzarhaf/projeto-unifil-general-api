<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Segredo de autenticação JWT
    |--------------------------------------------------------------------------
    |
    | Defina no .env: é usado para assinar os tokens. Há um comando para gerá-lo:
    | `php artisan jwt:secret`
    |
    | Obs.: só vale para algoritmos simétricos (HMAC); RSA e ECDSA usam um par
    | de chaves pública/privada (veja abaixo).
    |
    */

    'secret' => env('JWT_SECRET'),

    /*
    |--------------------------------------------------------------------------
    | Chaves de autenticação JWT
    |--------------------------------------------------------------------------
    |
    | O algoritmo define se os tokens são assinados com uma string aleatória
    | (`JWT_SECRET`) ou com as chaves pública e privada abaixo.
    |
    | Algoritmos simétricos:
    | HS256, HS384 e HS512 usam `JWT_SECRET`.
    |
    | Algoritmos assimétricos:
    | RS256, RS384 e RS512 / ES256, ES384 e ES512 usam as chaves abaixo.
    |
    */

    'keys' => [
        /*
        |--------------------------------------------------------------------------
        | Chave pública
        |--------------------------------------------------------------------------
        |
        | Caminho ou recurso da chave pública.
        |
        | Ex.: 'file://path/to/public/key'
        |
        */

        'public' => env('JWT_PUBLIC_KEY'),

        /*
        |--------------------------------------------------------------------------
        | Chave privada
        |--------------------------------------------------------------------------
        |
        | Caminho ou recurso da chave privada.
        |
        | Ex.: 'file://path/to/private/key'
        |
        */

        'private' => env('JWT_PRIVATE_KEY'),

        /*
        |--------------------------------------------------------------------------
        | Senha
        |--------------------------------------------------------------------------
        |
        | Senha da chave privada. Pode ser null se não houver.
        |
        */

        'passphrase' => env('JWT_PASSPHRASE'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Validade do JWT
    |--------------------------------------------------------------------------
    |
    | Tempo (em minutos) durante o qual o token é válido. O padrão é 1 hora.
    |
    | Com null, o token nunca expira, o que alguns querem para, por exemplo,
    | um app mobile.
    | Não é recomendado: garanta que haja como revogar o token se necessário.
    | Atenção: com null, remova 'exp' da lista 'required_claims'.
    |
    */

    'ttl' => (int) env('JWT_TTL', 60),

    /*
    |--------------------------------------------------------------------------
    | Validade da renovação
    |--------------------------------------------------------------------------
    |
    | Tempo (em minutos) durante o qual o token pode ser renovado: é a janela
    | em que o usuário renova o token sem precisar se autenticar de novo.
    |
    | Por padrão, a renovação NÃO emite um novo "iat" (issued at). Com true,
    | cada renovação emite um novo "iat" e estende o prazo a partir da última
    | renovação, resultando em uma janela móvel.
    |
    | Para manter uma janela fluida a partir da última renovação (o comportamento entre
    | as versões 2.5.0 e 2.8.2), defina "refresh_iat" como true. Assim, a janela
    | se renova a cada renovação.
    |
    | O padrão é 2 semanas.
    |
    | Com null, a renovação não tem prazo, o que alguns preferem a tokens que
    | nunca expiram, por exemplo, em um app mobile.
    | Não é recomendado: garanta que haja como revogar o token se necessário.
    |
    */

    'refresh_iat' => env('JWT_REFRESH_IAT', false),
    'refresh_ttl' => (int) env('JWT_REFRESH_TTL', 20160),

    /*
    |--------------------------------------------------------------------------
    | Algoritmo de hash do JWT
    |--------------------------------------------------------------------------
    |
    | Algoritmo de hash usado para assinar o token.
    |
    | Valores possíveis: https://github.com/namshi/jose/tree/master/src/Namshi/JOSE/Signer/OpenSSL
    |
    */

    'algo' => env('JWT_ALGO', 'HS256'),

    /*
    |--------------------------------------------------------------------------
    | Claims obrigatórias
    |--------------------------------------------------------------------------
    |
    | Claims que todo token precisa ter. Se alguma faltar no payload, é lançada
    | uma TokenInvalidException.
    |
    */

    'required_claims' => [
        'iss',
        'iat',
        'exp',
        'nbf',
        'sub',
        'jti',
    ],

    /*
    |--------------------------------------------------------------------------
    | Claims persistentes
    |--------------------------------------------------------------------------
    |
    | Claims mantidas na renovação do token, além de `sub` e `iat`, que são
    | mantidas automaticamente.
    |
    | Obs.: claim inexistente é ignorada.
    |
    */

    'persistent_claims' => [
        // 'foo',
        // 'bar',
    ],

    /*
    |--------------------------------------------------------------------------
    | Travar o subject
    |--------------------------------------------------------------------------
    |
    | Define se a claim `prv` é adicionada ao token automaticamente. Com vários
    | models de autenticação (ex.: `App\User` e `App\OtherPerson`), impede que
    | uma requisição se passe por outra quando dois tokens têm o mesmo id em
    | models diferentes.
    |
    | Em casos específicos, como quando há um só model de autenticação, dá
    | para desligar e economizar um pouco no tamanho do token.
    |
    */

    'lock_subject' => true,

    /*
    |--------------------------------------------------------------------------
    | Tolerância
    |--------------------------------------------------------------------------
    |
    | Dá uma "tolerância" às claims de tempo do JWT, para absorver pequenas
    | diferenças de relógio entre os servidores.
    |
    | Vale para as claims `iat`, `nbf` e `exp`.
    |
    | Em segundos; use só se souber que precisa.
    |
    */

    'leeway' => (int) env('JWT_LEEWAY', 0),

    /*
    |--------------------------------------------------------------------------
    | Blacklist ativa
    |--------------------------------------------------------------------------
    |
    | Para invalidar tokens, a blacklist precisa estar ativa. Se não precisar
    | disso, use false.
    |
    */

    'blacklist_enabled' => env('JWT_BLACKLIST_ENABLED', true),

    /*
    | -------------------------------------------------------------------------
    | Carência da blacklist
    | -------------------------------------------------------------------------
    |
    | Com várias requisições simultâneas usando o mesmo JWT, algumas podem
    | falhar porque o token é regenerado a cada requisição.
    |
    | A carência, em segundos, evita a falha das requisições paralelas.
    |
    */

    'blacklist_grace_period' => (int) env('JWT_BLACKLIST_GRACE_PERIOD', 0),

    /*
    |--------------------------------------------------------------------------
    | Exibir token da blacklist
    |--------------------------------------------------------------------------
    |
    | Define se a exceção de token na blacklist aparece nos logs do Laravel.
    |
    */

    'show_black_list_exception' => env('JWT_SHOW_BLACKLIST_EXCEPTION', true),

    /*
    |--------------------------------------------------------------------------
    | Criptografia dos cookies
    |--------------------------------------------------------------------------
    |
    | Por segurança, o Laravel criptografa os cookies por padrão. Para não
    | descriptografar os cookies, configure o Laravel para não criptografar o
    | cookie do token, incluindo o nome dele no array $except do middleware
    | "EncryptCookies" do Laravel. Detalhes em
    | https://laravel.com/docs/master/responses#cookies-and-encryption
    |
    | Use true para descriptografar os cookies.
    |
    */

    'decrypt_cookies' => false,

    /*
    |--------------------------------------------------------------------------
    | Nome do cookie
    |--------------------------------------------------------------------------
    |
    | Nome do cookie que guarda o token.
    |
    */

    'cookie_key_name' => 'token',

    /*
    |--------------------------------------------------------------------------
    | Providers
    |--------------------------------------------------------------------------
    |
    | Providers usados pelo pacote.
    |
    */

    'providers' => [
        /*
        |--------------------------------------------------------------------------
        | Provider do JWT
        |--------------------------------------------------------------------------
        |
        | Provider que cria e decodifica os tokens.
        |
        */

        'jwt' => PHPOpenSourceSaver\JWTAuth\Providers\JWT\Lcobucci::class,

        /*
        |--------------------------------------------------------------------------
        | Provider de autenticação
        |--------------------------------------------------------------------------
        |
        | Provider que autentica os usuários.
        |
        */

        'auth' => PHPOpenSourceSaver\JWTAuth\Providers\Auth\Illuminate::class,

        /*
        |--------------------------------------------------------------------------
        | Provider de armazenamento
        |--------------------------------------------------------------------------
        |
        | Provider que guarda os tokens da blacklist.
        |
        */

        'storage' => PHPOpenSourceSaver\JWTAuth\Providers\Storage\Illuminate::class,
    ],
];
