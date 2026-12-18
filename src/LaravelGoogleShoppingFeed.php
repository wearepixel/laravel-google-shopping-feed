<?php

declare(strict_types=1);

namespace Wearepixel\LaravelGoogleShoppingFeed;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Response as ResponseFacade;
use Spatie\ArrayToXml\ArrayToXml;
use Wearepixel\LaravelGoogleShoppingFeed\Exceptions\MissingRequiredFieldException;

class LaravelGoogleShoppingFeed
{
    public readonly string $title;
    public readonly string $description;
    public readonly string $link;

    protected array $products = [];

    protected const array REQUIRED_PRODUCT_FIELDS = [
        'id',
        'link',
        'title',
        'g:price',
        'g:image_link',
    ];

    public static function init(string $title = '', string $description = '', string $link = ''): static
    {
        $feed = new static;
        $feed->title = $title;
        $feed->description = $description;
        $feed->link = $link;

        return $feed;
    }

    public function addItem(array $item): void
    {
        foreach (self::REQUIRED_PRODUCT_FIELDS as $field) {
            if (! isset($item[$field])) {
                throw new MissingRequiredFieldException("Required field '{$field}' is missing");
            }
        }

        $this->products[] = $item;
    }

    public function toXml(): string
    {
        $channel = [
            'title' => $this->title,
            'description' => $this->description,
            'link' => $this->link,
        ];

        if ($this->products !== []) {
            $channel['item'] = $this->products;
        }

        $xml = ArrayToXml::convert(['channel' => $channel], [
            'rootElementName' => 'rss',
            '_attributes' => [
                'xmlns:g' => 'http://base.google.com/ns/1.0',
                'version' => '2.0',
            ],
        ]);

        // DOMDocument adds a line break after the XML declaration and at the end of the document.
        return rtrim((string) preg_replace('/\?>\n/', '?>', $xml, 1), "\n");
    }

    public function generate(): Response
    {
        return ResponseFacade::make($this->toXml(), headers: ['Content-Type' => 'application/rss+xml']);
    }
}
