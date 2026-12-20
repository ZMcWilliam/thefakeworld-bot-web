<?php
require_once __DIR__ . '/DatabaseConfig.php';

class Config {
    private static ?Config $instance = null;

    // Discord OAuth2 client secret
    private string $discordClientSecret;

    // Internal bot web API
    private string $botApiBaseUrl;
    private string $botApiToken;

    // Databases
    private DatabaseConfig $botLowDB;
    private DatabaseConfig $botHighDB;

    private function __construct(string $path) {
        if (!is_file($path)) {
            throw new Exception("Missing config file ($path)");
        }

        $settings = require $path;
        if (!is_array($settings)) {
            throw new Exception("Invalid config format");
        }

        $this->discordClientSecret = $settings['discord']['client_secret'];

        $this->botApiBaseUrl = rtrim($settings['bot_api']['base_url'], '/');
        $this->botApiToken = $settings['bot_api']['token'];

        $this->botLowDB = new DatabaseConfig(
            $settings['database']['bot']['host'],
            $settings['database']['bot']['user'],
            $settings['database']['bot']['password'],
            $settings['database']['bot']['database'],
        );

        $this->botHighDB = new DatabaseConfig(
            $settings['database']['bot_high']['host'],
            $settings['database']['bot_high']['user'],
            $settings['database']['bot_high']['password'],
            $settings['database']['bot_high']['database'],
        );
    }

    private function __clone() {}
    public function __wakeup() {}

    private static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self(__DIR__ . '/settings.php');
        }
        return self::$instance;
    }

    public static function getDiscordClientSecret(): string {
        return self::getInstance()->discordClientSecret;
    }

    public static function getBotApiBaseUrl(): string {
        return self::getInstance()->botApiBaseUrl;
    }

    public static function getBotApiToken(): string {
        return self::getInstance()->botApiToken;
    }

    public static function getBotLowDB(): mysqli {
        return self::getInstance()->botLowDB->getConnection();
    }

    public static function getBotHighDB(): mysqli {
        return self::getInstance()->botHighDB->getConnection();
    }
}
