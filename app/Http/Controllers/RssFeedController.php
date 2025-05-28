<?php

namespace App\Http\Controllers;
use \SimplePie\SimplePie;

use Illuminate\Http\Request;

class RssFeedController extends Controller
{
        public function index()
    {
        // URL dari RSS Feed yang ingin diambil
        $feedUrl = 'https://feeds.feedburner.com/TheHackersNews';

        // Inisialisasi SimplePie untuk mengambil RSS feed
        $feed = new SimplePie();
        $feed->set_feed_url($feedUrl);
        $feed->enable_cache(false);
        $feed->init();
        $feed->handle_content_type();
        if ($feed->error()) {
            dd($feed->error());
        }
        $articles = $feed->get_items();
        $articles = array_slice($articles, 0);
        foreach ($articles as $article) {
            // Mencari tag <enclosure> untuk gambar
            $enclosures = $article->get_enclosures();
            
            // Jika tag enclosure ditemukan, simpan URL-nya
            if (!empty($enclosures)) {
                // Ambil URL pertama dari enclosure (biasanya adalah gambar)
                $article->image_url = $enclosures[0]->get_link();
            } else {
                // Jika tidak ada enclosure, set image_url ke null
                $article->image_url = null;
            }
        }
        return view('news', compact('articles'));
    }
}
