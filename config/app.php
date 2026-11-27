<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Nome da aplicação
    |--------------------------------------------------------------------------
    |
    | Nome da aplicação, usado quando o framework precisa exibi-lo em uma
    | notificação ou em outro elemento de interface.
    |
    */

    'name' => env('APP_NAME', 'Laravel'),

    /*
    |--------------------------------------------------------------------------
    | Ambiente da aplicação
    |--------------------------------------------------------------------------
    |
    | Define o "ambiente" em que a aplicação está rodando, o que pode influenciar
    | a configuração dos serviços que ela usa. Defina no arquivo ".env".
    |
    */

    'env' => env('APP_ENV', 'production'),

    /*
    |--------------------------------------------------------------------------
    | Modo de depuração
    |--------------------------------------------------------------------------
    |
    | Com o modo de depuração ligado, todo erro mostra mensagens detalhadas com
    | stack trace. Desligado, mostra uma página de erro genérica.
    |
    */

    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | URL da aplicação
    |--------------------------------------------------------------------------
    |
    | Usada pelo console para gerar URLs nos comandos do Artisan. Deve ser a
    | raiz da aplicação.
    |
    */

    'url' => env('APP_URL', 'http://localhost'),

    'frontend_url' => env('FRONTEND_URL', 'http://localhost'),

    /*
    |--------------------------------------------------------------------------
    | Fuso horário
    |--------------------------------------------------------------------------
    |
    | Fuso horário padrão da aplicação, usado pelas funções de data e hora do
    | PHP. O padrão é "UTC", adequado à maioria dos casos.
    |
    */

    'timezone' => 'UTC',

    /*
    |--------------------------------------------------------------------------
    | Idioma da aplicação
    |--------------------------------------------------------------------------
    |
    | Idioma padrão dos métodos de tradução/localização do Laravel. Aceita
    | qualquer idioma para o qual haja strings de tradução.
    |
    */

    'locale' => env('APP_LOCALE', 'en'),

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    'faker_locale' => env('APP_FAKER_LOCALE', 'en_US'),

    /*
    |--------------------------------------------------------------------------
    | Chave de criptografia
    |--------------------------------------------------------------------------
    |
    | Usada pelos serviços de criptografia do Laravel. Deve ser uma string
    | aleatória de 32 caracteres para que os valores criptografados sejam
    | seguros. Defina antes de publicar a aplicação.
    |
    */

    'cipher' => 'AES-256-CBC',

    'key' => env('APP_KEY'),

    'previous_keys' => [
        ...array_filter(
            explode(',', (string) env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | Driver do modo de manutenção
    |--------------------------------------------------------------------------
    |
    | Driver que controla o "modo de manutenção" do Laravel. O driver "cache"
    | permite controlar o modo de manutenção em várias máquinas.
    |
    | Drivers suportados: "file", "cache"
    |
    */

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

];
