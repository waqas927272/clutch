<?php

namespace App\Http\Controllers\SEOs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Pages extends SEO
{
    /**
     * Generate SEO meta data as HTML tags.
     *
     * This method generates HTML tags for SEO meta data including title, description, and keywords
     * based on the provided data.
     *
     * @param string $title       The title of the page.
     * @param string $description The description meta tag for the page.
     * @param string $keywords    The keywords meta tag for the page.
     * @param bool   $echo        Whether to echo the generated HTML or return it.
     * @return string|null If $echo is true, returns null; otherwise, returns the generated HTML tags.
     */
    public static function generate(string $title, string $description, string $keywords, string $image = '/favicon.ico', string $url = '/', bool $echo = false): ?string
    {
        // Constructing the title tag
        $titleMeta = !empty($title) ? "<title>$title | </title>" : ''; 
        
        // Constructing the description meta tag
        $descriptionMeta = !empty($description) ? "<meta name='description' content='$description'>" : ''; 
        
        // Constructing the keywords meta tag
        $keywordsMeta = !empty($keywords) ? "<meta name='keywords' content='$keywords'>" : ''; 
        
        // Constructing the social meta data
        $socialMetaTitle = !empty($title) ? "<meta property='og:title' content='$title'>" : '';
        $socialMetaDescription = !empty($description) ? "<meta property='og:description' content='$description'>" : '';
        $socialMetaImage = !empty($image) ? "<meta property='og:image' content='$image'>" : '';
        $socialMetaUrl = !empty($url) ? "<meta property='og:url' content='$url'>" : '';
        $socialMetaType = "<meta property='og:type' content='website'>";
        $favIco = '<link rel="apple-touch-icon" sizes="180x180" href="/fav/apple-touch-icon.png">
        <link rel="icon" type="image/png" sizes="32x32" href="/fav/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="16x16" href="/fav/favicon-16x16.png">
        <link rel="manifest" href="/fav/site.webmanifest">';

    
        // Constructing the HTML string by concatenating title, description, keywords, and social meta data
        $html = $titleMeta . $descriptionMeta . $keywordsMeta . $favIco . $socialMetaTitle . $socialMetaDescription . $socialMetaImage . $socialMetaUrl . $socialMetaType;
    
        // Echo the HTML if $echo is true
        if ($echo) {
            echo $html;
            return null;
        }
    
        // Otherwise, return the HTML
        return $html;
    }
    
     
}
