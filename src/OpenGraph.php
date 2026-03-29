<?php

namespace TobiasRoeder\OpenGraph;

class OpenGraph
{
    private bool $newLine = false;
    private ?string $title = null;
    private ?string $description = null;
    private ?string $image = null;
    private ?string $imageAlt = null;
    private ?int $imageWidth = null;
    private ?int $imageHeight = null;
    private ?string $url = null;
    private ?string $type = null;
    private ?string $siteName = null;
    private ?string $locale = null;
    private ?string $publishedTime = null;
    private ?string $modifiedTime = null;
    private ?string $author = null;
    private ?string $section = null;
    private array $tags = [];

    public function __toString()
    {
        return $this->render();
    }

    public function setNewLine(bool $newLine): OpenGraph
    {
        $this->newLine = $newLine;
        return $this;
    }

    public function setTitle(string $title): OpenGraph
    {
        $this->title = $title;
        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setDescription(string $description): OpenGraph
    {
        $this->description = $description;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setImage(string $image): OpenGraph
    {
        $this->image = $image;
        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImageAlt(string $imageAlt): OpenGraph
    {
        $this->imageAlt = $imageAlt;
        return $this;
    }

    public function getImageAlt(): ?string
    {
        return $this->imageAlt;
    }

    public function setImageWidth(int $imageWidth): OpenGraph
    {
        $this->imageWidth = $imageWidth;
        return $this;
    }

    public function getImageWidth(): ?int
    {
        return $this->imageWidth;
    }

    public function setImageHeight(int $imageHeight): OpenGraph
    {
        $this->imageHeight = $imageHeight;
        return $this;
    }

    public function getImageHeight(): ?int
    {
        return $this->imageHeight;
    }


    public function setUrl(string $url): OpenGraph
    {
        $this->url = $url;
        return $this;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setType(string $type): OpenGraph
    {
        $this->type = $type;
        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setSiteName(string $siteName): OpenGraph
    {
        $this->siteName = $siteName;
        return $this;
    }

    public function getSiteName(): ?string
    {
        return $this->siteName;
    }

    public function setLocale(string $locale): OpenGraph
    {
        $this->locale = $locale;
        return $this;
    }

    public function getLocale(): ?string
    {
        return $this->locale;
    }

    public function setPublishedTime(string $publishedTime): OpenGraph
    {
        if (false === $this->validISO8601Date($publishedTime)) {
            throw new \Exception('Published time is not in ISO 8601 format');
        }

        $this->publishedTime = $publishedTime;
        return $this;
    }

    public function getPublishedTime(): ?string
    {
        return $this->publishedTime;
    }

    public function setModifiedTime(string $modifiedTime): OpenGraph
    {
        if (false === $this->validISO8601Date($modifiedTime)) {
            throw new \Exception('Modified time is not in ISO 8601 format');
        }

        $this->modifiedTime = $modifiedTime;
        return $this;
    }

    public function getModifiedTime(): ?string
    {
        return $this->modifiedTime;
    }

    public function setAuthor(string $author): OpenGraph
    {
        $this->author = $author;
        return $this;
    }

    public function getAuthor(): ?string
    {
        return $this->author;
    }

    public function setSection(string $section): OpenGraph
    {
        $this->section = $section;
        return $this;
    }

    public function getSection(): ?string
    {
        return $this->section;
    }

    public function addTag(string $tag): OpenGraph
    {
        $this->tags[] = $tag;
        return $this;
    }

    public function setTags(string ...$tags): OpenGraph
    {
        $this->tags = $tags;
        return $this;
    }

    public function getTags(): array
    {
        return $this->tags;
    }

    public function render(): string
    {
        $metaTags = [];

        foreach ($this->getMetaTagsConfig() as [$property, $value]) {
            if (null !== $value) {
                $metaTags[] = $this->metaTemplate($property, $value);
            }
        }

        foreach ($this->tags as $tag) {
            $metaTags[] = $this->metaTemplate('article:tag', $tag);
        }

        return \implode($this->newLine ? PHP_EOL : '', $metaTags);
    }

    private function getMetaTagsConfig(): array
    {
        return [
            ['og:title', $this->title],
            ['og:description', $this->description],
            ['og:image', $this->image],
            ['og:image:alt', $this->imageAlt],
            ['og:image:width', $this->imageWidth],
            ['og:image:height', $this->imageHeight],
            ['og:url', $this->url],
            ['og:type', $this->type],
            ['og:site_name', $this->siteName],
            ['og:locale', $this->locale],
            ['article:published_time', $this->publishedTime],
            ['article:modified_time', $this->modifiedTime],
            ['article:author', $this->author],
            ['article:section', $this->section],
        ];
    }

    private function metaTemplate(string $property, string|int $content): string
    {
        return sprintf('<meta property="%s" content="%s">', $property, htmlspecialchars((string) $content, ENT_QUOTES));
    }

    private function validISO8601Date(string $value): bool
    {
        $dateTime = \DateTime::createFromFormat('Y-m-d\TH:i:s\Z', $value);
        return $dateTime && $dateTime->format('Y-m-d\TH:i:s\Z') === $value;
    }

    public static function formatISO8601(\DateTime $date): string
    {
        return $date->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d\TH:i:s\Z');
    }
}
