<?php

namespace App\Http\Controllers\SEOs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SEO extends Controller
{
 /**
     * Render a view with SEO meta data.
     *
     * This method renders a view with SEO meta data included in the HTML head section.
     *
     * @param string|null $view      The view name.
     * @param array       $data      The view data.
     * @param array       $mergeData The merge data.
     * @return \Illuminate\Contracts\View\View
     */
    public static function view($view = null, $data = [], $mergeData = [])
    {
        // Ensure that required data for SEO meta tags is provided
        $title = $data['title'] ?? '';
        $description = $data['description'] ?? '';
        $keywords = $data['keywords'] ?? '';
        $url = $data['url'] ?? '';
        $image = $data['image'] ?? '';
    
        // Generate SEO meta tags
        $seoHtml = Pages::generate($title, $description, $keywords, $image, $url);
    
        // Pass SEO meta data to the view
        $data['seoHtml'] = $seoHtml;
    
        // Unset title, description, and keywords to clear their values
        unset($data['title'], $data['description'], $data['keywords']);
    
        // Render the view
        $viewContent = view($view, $data, $mergeData);
    
        // If $seoHtml is not empty, echo it
        if (!empty($seoHtml)) {
            echo $seoHtml;
        }
    
        return $viewContent;
    }
    
}
