<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('clean_text')) {
    function clean_text($text)
    {
        $text = trim((string)$text);
        $text = preg_replace('/\s+/', ' ', $text);
        return $text;
    }
}

if (!function_exists('parse_percent_value')) {
    function parse_percent_value($text)
    {
        if (preg_match('/([\d\.]+)/', $text, $matches)) {
            return (float)$matches[1];
        }
        return null;
    }
}

if (!function_exists('parse_int_value')) {
    function parse_int_value($text)
    {
        if (preg_match('/(\d+)/', $text, $matches)) {
            return (int)$matches[1];
        }
        return null;
    }
}

if (!function_exists('extract_name_from_alt')) {
    function extract_name_from_alt($alt)
    {
        $alt = clean_text($alt);

        $specialMap = array(
            'The Adaptive Force Shard' => 'Adaptive Force',
            'The Attack Speed Shard' => 'Attack Speed',
            'The Ability Haste Shard' => 'Ability Haste',
            'The Move Speed Shard' => 'Move Speed',
            'The Health Scaling Shard' => 'Health Scaling',
            'The Health Shard' => 'Health',
            'The Tenacity and Slow Resist Shard' => 'Tenacity and Slow Resist',
        );

        if (isset($specialMap[$alt])) {
            return $specialMap[$alt];
        }

        $prefixes = array(
            'The Keystone ',
            'The Rune Tree ',
            'The Rune ',
        );

        foreach ($prefixes as $prefix) {
            if (strpos($alt, $prefix) === 0) {
                return trim(substr($alt, strlen($prefix)));
            }
        }

        return $alt;
    }
}

if (!function_exists('build_signature')) {
    function build_signature($build)
    {
        $primary = array();
        if (!empty($build['primary_tree']['rows'])) {
            foreach ($build['primary_tree']['rows'] as $row) {
                $primary[] = !empty($row['selected']['name']) ? $row['selected']['name'] : 'NONE';
            }
        }

        $secondary = array();
        if (!empty($build['secondary_tree']['rows'])) {
            foreach ($build['secondary_tree']['rows'] as $row) {
                $secondary[] = !empty($row['selected']['name']) ? $row['selected']['name'] : 'NONE';
            }
        }

        $shards = array();
        if (!empty($build['stat_shards'])) {
            foreach ($build['stat_shards'] as $slot) {
                $shards[] = !empty($slot['selected']['name']) ? $slot['selected']['name'] : 'NONE';
            }
        }

        return ($build['champion'] ?? '') . '::' .
            implode('|', $primary) . '::' .
            implode('|', $secondary) . '::' .
            implode('|', $shards);
    }
}
