<?php

namespace TobiasRoeder\OpenGraph;

/**
 * == og ==
 * title
 * description
 * image
 * url
 * type
 * site_name
 * locale
 * image alt
 * image width
 * image height
 * 
 * == article ==
 * published_time
 * modified_time
 * section
 * tag
 */

class OpenGraph
{
    private $title;
    private $description;

    public function __toString()
    {
        return $this->render();
    }

    public function setTitle(string $title): OpenGraph
    {
        $this->title = $title;
        return $this;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setDescription(string $description): OpenGraph
    {
        $this->description = $description;
        return $this;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function render(): string
    {
        return <<<HTML
        <em>$this->title</em>
        <em>$this->description</em>
        HTML;
    }
}
