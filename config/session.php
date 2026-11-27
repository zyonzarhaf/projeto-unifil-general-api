<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Driver de sessão padrão
    |--------------------------------------------------------------------------
    |
    | Driver de sessão das requisições. O Laravel suporta vários armazenamentos;
    | o banco de dados é uma ótima escolha padrão.
    |
    | Suportados: "file", "cookie", "database", "memcached",
    |             "redis", "dynamodb", "array"
    |
    */

    'driver' => env('SESSION_DRIVER', 'database'),

    /*
    |--------------------------------------------------------------------------
    | Duração da sessão
    |--------------------------------------------------------------------------
    |
    | Minutos que a sessão pode ficar ociosa antes de expirar. Para expirar ao
    | fechar o navegador, use a opção expire_on_close.
    |
    */

    'lifetime' => (int) env('SESSION_LIFETIME', 120),

    'expire_on_close' => env('SESSION_EXPIRE_ON_CLOSE', false),

    /*
    |--------------------------------------------------------------------------
    | Criptografia da sessão
    |--------------------------------------------------------------------------
    |
    | Criptografa todos os dados da sessão antes de guardá-los. A criptografia
    | é feita pelo Laravel, e a sessão é usada normalmente.
    |
    */

    'encrypt' => env('SESSION_ENCRYPT', false),

    /*
    |--------------------------------------------------------------------------
    | Local dos arquivos de sessão
    |--------------------------------------------------------------------------
    |
    | Com o driver "file", os arquivos de sessão ficam em disco. O local padrão
    | é definido aqui, mas pode ser outro.
    |
    */

    'files' => storage_path('framework/sessions'),

    /*
    |--------------------------------------------------------------------------
    | Conexão de banco da sessão
    |--------------------------------------------------------------------------
    |
    | Com os drivers "database" ou "redis", conexão usada para as sessões.
    | Deve ser uma das conexões configuradas no banco.
    |
    */

    'connection' => env('SESSION_CONNECTION'),

    /*
    |--------------------------------------------------------------------------
    | Tabela de sessões
    |--------------------------------------------------------------------------
    |
    | Com o driver "database", tabela que guarda as sessões. Há um padrão
    | razoável, mas pode ser outra.
    |
    */

    'table' => env('SESSION_TABLE', 'sessions'),

    /*
    |--------------------------------------------------------------------------
    | Store de cache da sessão
    |--------------------------------------------------------------------------
    |
    | Com os backends de sessão baseados em cache, store que guarda os dados
    | da sessão entre requisições. Deve ser um dos stores de cache definidos.
    |
    | Afeta: "dynamodb", "memcached", "redis"
    |
    */

    'store' => env('SESSION_STORE'),

    /*
    |--------------------------------------------------------------------------
    | Sorteio da limpeza de sessões
    |--------------------------------------------------------------------------
    |
    | Alguns drivers precisam limpar manualmente as sessões antigas. Esta é a
    | chance de a limpeza acontecer em uma requisição. O padrão é 2 em 100.
    |
    */

    'lottery' => [2, 100],

    /*
    |--------------------------------------------------------------------------
    | Nome do cookie de sessão
    |--------------------------------------------------------------------------
    |
    | Nome do cookie de sessão criado pelo framework. Normalmente não precisa
    | mudar: isso não traz ganho real de segurança.
    |
    */

    'cookie' => env(
        'SESSION_COOKIE',
        Str::slug((string) env('APP_NAME', 'laravel')).'-session'
    ),

    /*
    |--------------------------------------------------------------------------
    | Caminho do cookie de sessão
    |--------------------------------------------------------------------------
    |
    | Caminho em que o cookie fica disponível. Normalmente é a raiz da
    | aplicação, mas pode ser mudado se necessário.
    |
    */

    'path' => env('SESSION_PATH', '/'),

    /*
    |--------------------------------------------------------------------------
    | Domínio do cookie de sessão
    |--------------------------------------------------------------------------
    |
    | Domínio e subdomínios em que o cookie de sessão fica disponível. Por
    | padrão, o domínio raiz e todos os subdomínios. Normalmente não muda.
    |
    */

    'domain' => env('SESSION_DOMAIN'),

    /*
    |--------------------------------------------------------------------------
    | Cookies só por HTTPS
    |--------------------------------------------------------------------------
    |
    | Com true, o navegador só devolve os cookies de sessão por HTTPS, para
    | que não sejam enviados quando não for seguro.
    |
    */

    'secure' => env('SESSION_SECURE_COOKIE'),

    /*
    |--------------------------------------------------------------------------
    | Acesso só por HTTP
    |--------------------------------------------------------------------------
    |
    | Com true, o JavaScript não acessa o valor do cookie, só o protocolo
    | HTTP. Dificilmente vale desligar.
    |
    */

    'http_only' => env('SESSION_HTTP_ONLY', true),

    /*
    |--------------------------------------------------------------------------
    | Cookies Same-Site
    |--------------------------------------------------------------------------
    |
    | Comportamento dos cookies em requisições cross-site; ajuda a mitigar
    | ataques CSRF. O padrão é "lax", que permite requisições cross-site
    | seguras.
    |
    | Veja: https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Set-Cookie#samesitesamesite-value
    |
    | Suportados: "lax", "strict", "none", null
    |
    */

    'same_site' => env('SESSION_SAME_SITE', 'lax'),

    /*
    |--------------------------------------------------------------------------
    | Cookies particionados
    |--------------------------------------------------------------------------
    |
    | Com true, o cookie fica preso ao site de nível superior em contexto
    | cross-site. O navegador aceita cookies particionados com a flag "secure"
    | e o atributo Same-Site "none".
    |
    */

    'partitioned' => env('SESSION_PARTITIONED_COOKIE', false),

];
