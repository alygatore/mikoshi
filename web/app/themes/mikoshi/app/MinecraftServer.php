<?php

namespace App;

use WP_Error;
use WP_REST_Request;
use WP_REST_Response;

class MinecraftServer
{
    private const SERVER_HOST = '213.170.135.167';
    private const SERVER_PORT = 25616;
    private const CACHE_KEY = 'mikoshi_server_status';
    private const CACHE_DURATION = 30;

    public static function register(): void
    {
        add_action('rest_api_init', function (): void {
            register_rest_route('mikoshi/v1', '/server-status', [
                'methods' => 'GET',
                'callback' => [self::class, 'getStatus'],
                'permission_callback' => '__return_true',
            ]);
        });
    }

    public static function getStatus(
        WP_REST_Request $request
    ): WP_REST_Response|WP_Error {
        $cachedStatus = get_transient(self::CACHE_KEY);

        if (is_array($cachedStatus)) {
            return new WP_REST_Response($cachedStatus, 200);
        }

        try {
            $status = self::queryServer(
                self::SERVER_HOST,
                self::SERVER_PORT
            );

            set_transient(
                self::CACHE_KEY,
                $status,
                self::CACHE_DURATION
            );

            return new WP_REST_Response($status, 200);
        } catch (\Throwable $exception) {
            return new WP_REST_Response([
                'online' => false,
                'players' => 0,
                'max_players' => 0,
                'error' => 'Serveur inaccessible',
            ], 200);
        }
    }

    private static function queryServer(
        string $host,
        int $port
    ): array {
        $socket = @fsockopen(
            $host,
            $port,
            $errorNumber,
            $errorMessage,
            2
        );

        if (! $socket) {
            throw new \RuntimeException($errorMessage);
        }

        stream_set_timeout($socket, 2);

        $packet = self::createHandshakePacket($host, $port);

        fwrite($socket, $packet);
        fwrite($socket, "\x01\x00");

        self::readVarInt($socket);

        $packetId = self::readVarInt($socket);

        if ($packetId !== 0) {
            fclose($socket);

            throw new \RuntimeException(
                'Réponse Minecraft invalide.'
            );
        }

        $length = self::readVarInt($socket);
        $json = '';

        while (strlen($json) < $length) {
            $chunk = fread(
                $socket,
                $length - strlen($json)
            );

            if ($chunk === false || $chunk === '') {
                break;
            }

            $json .= $chunk;
        }

        fclose($socket);

        $data = json_decode($json, true);

        if (
            ! is_array($data)
            || ! isset($data['players'])
        ) {
            throw new \RuntimeException(
                'Statut Minecraft introuvable.'
            );
        }

        return [
            'online' => true,
            'players' => (int) (
                $data['players']['online'] ?? 0
            ),
            'max_players' => (int) (
                $data['players']['max'] ?? 0
            ),
            'version' => (string) (
                $data['version']['name'] ?? ''
            ),
        ];
    }

    private static function createHandshakePacket(
        string $host,
        int $port
    ): string {
        $protocolVersion = 767;

        $data = self::writeVarInt(0);
        $data .= self::writeVarInt($protocolVersion);
        $data .= self::writeVarInt(strlen($host));
        $data .= $host;
        $data .= pack('n', $port);
        $data .= self::writeVarInt(1);

        return self::writeVarInt(strlen($data)) . $data;
    }

    private static function writeVarInt(int $value): string
    {
        $result = '';

        do {
            $temp = $value & 0b01111111;
            $value >>= 7;

            if ($value !== 0) {
                $temp |= 0b10000000;
            }

            $result .= chr($temp);
        } while ($value !== 0);

        return $result;
    }

    private static function readVarInt($socket): int
    {
        $value = 0;
        $position = 0;

        while (true) {
            $currentByte = ord(fread($socket, 1));

            $value |= (
                $currentByte & 0b01111111
            ) << $position;

            if (
                ($currentByte & 0b10000000) === 0
            ) {
                break;
            }

            $position += 7;

            if ($position >= 32) {
                throw new \RuntimeException(
                    'VarInt trop grand.'
                );
            }
        }

        return $value;
    }
}

MinecraftServer::register();