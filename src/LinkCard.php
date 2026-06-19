<?php

namespace App\Card;

class LinkCard
{
    private string $url;
    private string $domain;
    private string $siteName;
    private string $title;
    private string $description;
    private string $icon;

    public function __construct(string $url, string $siteName, string $title, string $description, string $icon = '')
    {
        $this->url = $url;
        $this->domain = parse_url($url, PHP_URL_HOST) ?? $url;
        $this->siteName = $siteName;
        $this->title = $title;
        $this->description = $description;
        $this->icon = $icon;
    }

    public function render(): string
    {
        $safeUrl = htmlspecialchars($this->url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $safeDomain = htmlspecialchars($this->domain, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $safeSiteName = htmlspecialchars($this->siteName, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $safeTitle = htmlspecialchars($this->title, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $safeDesc = htmlspecialchars($this->description, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $safeIcon = htmlspecialchars($this->icon, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $html = <<<HTML
<div class="link-card">
    <a href="{$safeUrl}" target="_blank" rel="noopener noreferrer" class="link-card-wrapper">
        <div class="link-card-content">
            <span class="link-card-domain">{$safeDomain}</span>
            <span class="link-card-site-name">{$safeSiteName}</span>
            <h3 class="link-card-title">{$safeTitle}</h3>
            <p class="link-card-description">{$safeDesc}</p>
        </div>
HTML;

        if ($safeIcon !== '') {
            $html .= <<<HTML
        <div class="link-card-icon">
            <img src="{$safeIcon}" alt="icon" width="48" height="48" loading="lazy" />
        </div>
HTML;
        }

        $html .= <<<HTML
    </a>
</div>
HTML;

        return $html;
    }

    public static function fromConfig(array $config): self
    {
        return new self(
            $config['url'],
            $config['site_name'],
            $config['title'],
            $config['description'],
            $config['icon'] ?? ''
        );
    }
}

function renderLinkCard(array $config): string
{
    $card = LinkCard::fromConfig($config);
    return $card->render();
}

// Example usage
$config = [
    'url' => 'https://main-qiyiguo.com',
    'site_name' => '奇异果体育',
    'title' => '奇异果体育 - 精彩赛事尽在掌握',
    'description' => '奇异果体育提供最新体育赛事直播、比分、资讯，覆盖足球、篮球、网球等多项目运动。',
    'icon' => '',
];

echo renderLinkCard($config);