<?php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use Log1x\AcfComposer\Builder;

class Amenities extends Block
{
    public $name = 'Amenities Sekcija';
    public $slug = 'amenities';
    public $description = 'Pogodnosti vile (jacuzzi, sauna, sobe, osobe).';
    public $category = 'formatting';
    public $icon = 'star-filled';
    public $keywords = ['amenities', 'pogodnosti', 'jacuzzi'];
    public $mode = 'edit';

    public function with(): array
    {
        return [
            'pogodnosti' => get_field('pogodnosti') ?: $this->defaultPogodnosti(),
        ];
    }

    protected function defaultPogodnosti(): array
    {
        return [
            ['ikonica' => '💦', 'naslov' => 'Privatni jacuzzi', 'opis' => 'Trenuci samo za vas'],
            ['ikonica' => '🔥', 'naslov' => 'Finska sauna', 'opis' => 'Vreme za opuštanje'],
            ['ikonica' => '🛏️', 'naslov' => 'Dve spavaće sobe', 'opis' => 'Udobnost i privatnost'],
            ['ikonica' => '👥', 'naslov' => 'Do šest osoba', 'opis' => 'Zajedno, u svom ritmu'],
        ];
    }

    public function fields(): array
    {
        $block = Builder::make('amenities');

        $block
            ->addRepeater('pogodnosti', [
                'label' => 'Pogodnosti',
                'button_label' => 'Dodaj pogodnost',
                'layout' => 'block',
                'max' => 6,
            ])
                ->addText('ikonica', [
                    'label' => 'Ikonica (emoji)',
                    'instructions' => 'Npr: 💦 🔥 🛏️ 👥',
                    'maxlength' => 4,
                ])
                ->addText('naslov', ['label' => 'Naziv'])
                ->addText('opis', ['label' => 'Kratak opis'])
            ->endRepeater();

        return $block->build();
    }
}