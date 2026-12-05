<?php
declare(strict_types=1);

namespace App\View\Cell;

use Cake\View\Cell;
use CakeStart\Utility\SafeUrl;

class HeroCell extends Cell
{
    public function display(string $title = '', string $text = '', string $button_text = '', string $button_url = ''): void
    {
        if (!SafeUrl::isAllowed($button_url)) {
            $button_url = '';
        }

        $this->set(compact('title', 'text', 'button_text', 'button_url'));
    }
}
