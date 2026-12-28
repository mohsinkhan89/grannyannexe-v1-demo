<?php

namespace App\Support;

use Illuminate\Support\Str;

class Seo
{
    public const ORGANIZATION = 'https://www.grannyannexecompany.co.uk/#organization';

    public static function json($value)
    {
        return json_encode($value, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    public static function summary($record)
    {
        if (trim((string) $record->meta_description) !== '') return trim($record->meta_description);
        $text = $record->short_description ?: ($record->description ?: $record->title);
        $text = html_entity_decode(strip_tags(preg_replace('/<[^>]+>/', ' ', (string) $text)), ENT_QUOTES, 'UTF-8');
        return Str::limit(trim(preg_replace('/\s+/u', ' ', $text)), 160);
    }

    public static function image($path)
    {
        return self::asset($path ? 'storage/' . str_replace('\\', '/', $path) : 'frontend/assets/img/hero/01-new.webp');
    }

    public static function contentImages($html)
    {
        return preg_replace_callback('/<img\b[^>]*\bsrc=(["\'])(.*?)\1[^>]*>/is', function ($match) {
            $parts = parse_url(html_entity_decode($match[2], ENT_QUOTES, 'UTF-8'));
            if ($parts === false || (isset($parts['host']) && !in_array($parts['host'], [request()->getHost(), 'www.grannyannexecompany.co.uk', 'grannyannexecompany.co.uk'], true))) return $match[0];
            $path = ltrim($parts['path'] ?? '', '/');
            if (!config('seo-images.' . str_replace('.', '|', $path))) return $match[0];
            $tag = preg_replace('/\s+(?:width|height|loading|decoding|srcset|sizes)=(["\']).*?\1/is', '', $match[0]);
            $tag = preg_replace_callback('/\bsrc=(["\']).*?\1/is', function () use ($path) {
                return 'src="' . e(self::asset($path)) . '"';
            }, $tag);
            return preg_replace('/<img\b/i', '<img' . self::imageAttributes(url($path), true), $tag, 1);
        }, $html ?? '');
    }

    public static function asset($path)
    {
        $path = str_replace('\\', '/', $path);
        $entry = config('seo-images.' . str_replace('.', '|', $path));
        return asset($entry ? $entry['src'] : $path);
    }

    public static function imageAttributes($source, $lazy = true, $sizes = '100vw', $includeDimensions = true, $minimumWidth = 0)
    {
        $path = parse_url($source, PHP_URL_PATH);
        $host = parse_url($source, PHP_URL_HOST);
        $attributes = $lazy ? ' loading="lazy" decoding="async"' : ' decoding="async"';
        if ($host && !in_array($host, [request()->getHost(), 'www.grannyannexecompany.co.uk', 'grannyannexecompany.co.uk'], true)) return $attributes;
        $path = ltrim(str_replace('\\', '/', $path ?? ''), '/');
        if (strpos($path, '..') !== false) return $attributes;
        $entry = config('seo-images.' . str_replace('.', '|', $path));
        if ($entry) {
            if ($includeDimensions) $attributes .= ' width="' . $entry['width'] . '" height="' . $entry['height'] . '"';
            $sources = [];
            // Tall cover crops need more source pixels than their visible width.
            foreach ($entry['variants'] as $width => $variant) {
                if ($width >= min($minimumWidth, $entry['width'])) $sources[] = asset($variant) . ' ' . $width . 'w';
            }
            $attributes .= ' srcset="' . e(implode(', ', $sources)) . '" sizes="' . e($sizes) . '"';
        } else {
            static $dimensions = [];
            if (!array_key_exists($path, $dimensions)) $dimensions[$path] = is_file(public_path($path)) ? @getimagesize(public_path($path)) : false;
            if ($includeDimensions && $dimensions[$path]) $attributes .= ' width="' . $dimensions[$path][0] . '" height="' . $dimensions[$path][1] . '"';
        }
        return $attributes;
    }

    public static function breadcrumbs(array $items)
    {
        $list = [];
        foreach ($items as $name => $url) {
            $list[] = ['@type' => 'ListItem', 'position' => count($list) + 1, 'name' => $name, 'item' => $url];
        }
        return ['@type' => 'BreadcrumbList', 'itemListElement' => $list];
    }

    public static function article($blog)
    {
        $url = route('blogDeails', $blog->slug);
        $image = self::image($blog->blog_img ?: $blog->detail_banner);
        $article = [
            '@type' => 'BlogPosting', '@id' => $url . '#article', 'url' => $url,
            'mainEntityOfPage' => ['@id' => $url . '#webpage'],
            'headline' => $blog->title, 'description' => self::summary($blog), 'inLanguage' => 'en-GB',
            'author' => ['@id' => self::ORGANIZATION], 'publisher' => ['@id' => self::ORGANIZATION],
            'image' => ['@id' => $url . '#primaryimage'],
        ];
        if ($blog->created_at) $article['datePublished'] = $blog->created_at->toAtomString();
        if ($blog->updated_at) $article['dateModified'] = $blog->updated_at->toAtomString();
        $breadcrumb = self::breadcrumbs(['Home' => route('index'), 'Blog' => route('blogs'), $blog->title => $url]);
        $breadcrumb['@id'] = $url . '#breadcrumb';
        return ['@context' => 'https://schema.org', '@graph' => [
            ['@type' => 'WebPage', '@id' => $url . '#webpage', 'url' => $url,
                'name' => $blog->title, 'description' => self::summary($blog),
                'breadcrumb' => ['@id' => $url . '#breadcrumb'], 'primaryImageOfPage' => ['@id' => $url . '#primaryimage']],
            $article,
            ['@type' => 'ImageObject', '@id' => $url . '#primaryimage', 'url' => $image, 'contentUrl' => $image, 'caption' => $blog->title],
            $breadcrumb,
        ]];
    }

    public static function service($service)
    {
        $url = route('servicedetail', $service->slug);
        return ['@context' => 'https://schema.org', '@graph' => [
            ['@type' => 'WebPage', '@id' => $url . '#webpage', 'url' => $url, 'name' => $service->title],
            ['@type' => 'Service', '@id' => $url . '#service', 'url' => $url, 'name' => $service->title,
                'description' => self::summary($service), 'provider' => ['@id' => self::ORGANIZATION]],
            self::breadcrumbs(['Home' => route('index'), 'Services' => route('service'), $service->title => $url]),
        ]];
    }

    // Correct known retired links in CMS HTML without changing external destinations.
    public static function content($html)
    {
        return preg_replace_callback('/(href\s*=\s*)(["\'])(.*?)\2/i', function ($match) {
            $url = html_entity_decode($match[3], ENT_QUOTES, 'UTF-8');
            $parts = parse_url($url);
            if ($parts === false || (isset($parts['host']) && !in_array($parts['host'], ['www.grannyannexecompany.co.uk', 'grannyannexecompany.co.uk'], true))) return $match[0];
            $map = config('seo.redirects');
            $path = rtrim($parts['path'] ?? '', '/');
            if (!isset($map[$path])) return $match[0];
            $target = url($map[$path]) . (isset($parts['query']) ? '?' . $parts['query'] : '') . (isset($parts['fragment']) ? '#' . $parts['fragment'] : '');
            return $match[1] . $match[2] . e($target) . $match[2];
        }, $html ?? '');
    }
}
