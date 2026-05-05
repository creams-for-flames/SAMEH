<?php

namespace App\Console\Commands;

use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use Illuminate\Console\Command;

class SiteMap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:sitemap';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate sitemap';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        app()->setLocale('ar');
        if (!file_exists(public_path('uploads/sitemaps')))
            mkdir(public_path('uploads/sitemaps'), 0777, true);
        $sitemap = \App::make('sitemap');
        $this->generate_posts_sitemap($sitemap);
        $this->generate_projects_sitemap($sitemap);
        $this->generate_pages_sitemap($sitemap);
        $sitemap->store('sitemapindex');
        $this->info('Sitemap updated successfully.');
    }

    public function generate_posts_sitemap(\Laravelium\Sitemap\Sitemap &$sitemap)
    {
        $count = Post::count();
        $per_page = 10000;
        $pages = intval(ceil($count / $per_page));
        $sitemapCounter = 1;
        for ($i = 1; $i <= $pages; $i++) {
            foreach (\App\Models\Post::paginate($per_page, ['*'], 'page', $i) as $r) {
                $sitemap->add(url('ar' . urldecode(route('post', [$r->id, $r->slug], false))), $r->updated_at, '0.8', 'weekly', $r->img ? [['url' => asset($r->img), 'title' => $r->img_caption ?: $r->ar_title]] : null);
            }
            $sitemap->store('xml', 'uploads/sitemaps/post-' . $sitemapCounter);
            $sitemap->addSitemap(url('uploads/sitemaps/post-' . $sitemapCounter . '.xml'));
            $sitemap->model->resetItems();
            $sitemapCounter++;
        }

    }

    public function generate_projects_sitemap(\Laravelium\Sitemap\Sitemap &$sitemap)
    {
        $count = Project::count();
        $per_page = 10000;
        $pages = intval(ceil($count / $per_page));
        $sitemapCounter = 1;
        for ($i = 1; $i <= $pages; $i++) {
            foreach (\App\Models\Project::paginate($per_page, ['*'], 'page', $i) as $r) {
                $sitemap->add(url('ar' . urldecode(route('project', [$r->id, $r->slug], false))), $r->updated_at, '0.8', 'weekly', $r->img ? [['url' => asset($r->img), 'title' => $r->img_caption ?: $r->ar_title]] : null);
            }
            $sitemap->store('xml', 'uploads/sitemaps/project-' . $sitemapCounter);
            $sitemap->addSitemap(url('uploads/sitemaps/project-' . $sitemapCounter . '.xml'));
            $sitemap->model->resetItems();
            $sitemapCounter++;
        }
    }

    public function generate_pages_sitemap(\Laravelium\Sitemap\Sitemap &$sitemap)
    {
        $count = Page::count();
        $per_page = 10000;
        $pages = intval(ceil($count / $per_page));
        $sitemapCounter = 1;
        for ($i = 1; $i <= $pages; $i++) {
            foreach (Page::paginate($per_page, ['*'], 'page', $i) as $r) {
                $sitemap->add(url('ar' . urldecode(route('page', [$r->id, $r->slug], false))), $r->updated_at, '0.8', 'weekly', $r->img ? [['url' => asset($r->img), 'title' => $r->img_caption ?: $r->ar_title]] : null);
            }
            $sitemap->store('xml', 'uploads/sitemaps/page-' . $sitemapCounter);
            $sitemap->addSitemap(url('uploads/sitemaps/page-' . $sitemapCounter . '.xml'));
            $sitemap->model->resetItems();
            $sitemapCounter++;
        }
    }
}
