<?php

namespace App\Console\Commands;

use App\Blog;
use App\Support\Seo;
use Illuminate\Console\Command;

class RepairSeoContent extends Command
{
    protected $signature = 'seo:repair-content {--write : Save the proposed metadata and internal link corrections}';
    protected $description = 'Preview or repair blank published blog metadata and retired internal links';

    public function handle()
    {
        $count = 0;
        Blog::where('status', 1)->orderBy('id')->chunkById(100, function ($blogs) use (&$count) {
            foreach ($blogs as $blog) {
                if (trim((string) $blog->meta_title) === '') $blog->meta_title = $blog->title;
                if (trim((string) $blog->meta_description) === '') $blog->meta_description = Seo::summary($blog);
                $blog->description = Seo::content($blog->description);
                if (!$blog->isDirty()) continue;
                $count++;
                $this->line($blog->slug . ': ' . implode(', ', array_keys($blog->getDirty())));
                if ($this->option('write')) {
                    // Metadata repairs should not claim the article was republished today.
                    $blog->timestamps = false;
                    $blog->save();
                }
            }
        });
        $this->info($count . ' articles ' . ($this->option('write') ? 'updated.' : 'would change. Use --write to save.'));
        return 0;
    }
}
