<?php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use Log1x\AcfComposer\Builder;

class Gallery extends Block
{
    public $name = 'Gallery Sekcija';
    public $slug = 'gallery';
    public $description = 'Editorial prikaz iskustva boravka.';
    public $category = 'formatting';
    public $icon = 'format-gallery';
    public $keywords = ['gallery', 'galerija', 'slike'];
    public $mode = 'edit';

    public function with(): array
    {
        return [
            'eyebrow'          => get_field('eyebrow') ?: 'Vreme koje pripada vama',
            'naslov'           => get_field('naslov') ?: 'Uživajte u malim stvarima.',
            'cta_tekst'        => get_field('cta_tekst') ?: 'Istražite galeriju',
            'cta_link'         => get_field('cta_link') ?: ['url' => home_url('/galerija/'), 'title' => 'Istražite galeriju'],

            'velika_slika'     => get_field('velika_slika') ?: null,
            'velika_badge'     => get_field('velika_badge') ?: 'Dnevni boravak',
            'velika_naslov'    => get_field('velika_naslov') ?: 'Večeri bez žurbe.',
            'velika_opis'      => get_field('velika_opis') ?: 'Udobnost doma, omiljeni film i vreme provedeno sa dragim ljudima.',
            'velika_features'  => get_field('velika_features') ?: 'Netflix, Dnevni boravak',

            'mala_1_slika'     => get_field('mala_1_slika') ?: null,
            'mala_1_badge'     => get_field('mala_1_badge') ?: 'Kuhinja',
            'mala_1_naslov'    => get_field('mala_1_naslov') ?: 'Jutra u svom ritmu.',
            'mala_1_opis'      => get_field('mala_1_opis') ?: 'Jutarnja kafa, zajednički doručak i dan koji počinje bez žurbe.',
            'mala_1_features'  => get_field('mala_1_features') ?: 'Kuhinja, Trpezarija',

            'mala_2_slika'     => get_field('mala_2_slika') ?: null,
            'mala_2_badge'     => get_field('mala_2_badge') ?: 'Wellness',
            'mala_2_naslov'    => get_field('mala_2_naslov') ?: 'Toplina koja opušta.',
            'mala_2_opis'      => get_field('mala_2_opis') ?: 'Prepustite se toplini finske saune i odvojite trenutak samo za sebe.',
            'mala_2_features'  => get_field('mala_2_features') ?: 'Finska sauna',
        ];
    }

    public function fields(): array
    {
        $block = Builder::make('gallery');

        $block
            ->addText('eyebrow', ['label' => 'Mali tekst iznad naslova'])
            ->addText('naslov', ['label' => 'Naslov'])
            ->addText('cta_tekst', ['label' => 'Tekst dugmeta'])
            ->addLink('cta_link', ['label' => 'Link dugmeta'])

            ->addMessage('Velika slika', 'Horizontalna fotografija dnevnog boravka.')
            ->addImage('velika_slika', ['label' => 'Slika', 'return_format' => 'array', 'preview_size' => 'medium'])
            ->addText('velika_badge', ['label' => 'Badge (gore levo)'])
            ->addText('velika_naslov', ['label' => 'Naslov'])
            ->addTextarea('velika_opis', ['label' => 'Opis', 'rows' => 2])
            ->addText('velika_features', [
                'label' => 'Kratke oznake (odvojene zarezom)',
                'instructions' => 'Npr: Netflix, Dnevni boravak',
            ])

            ->addMessage('Mala slika 1', 'Horizontalna fotografija kuhinje.')
            ->addImage('mala_1_slika', ['label' => 'Slika', 'return_format' => 'array', 'preview_size' => 'medium'])
            ->addText('mala_1_badge', ['label' => 'Badge (gore levo)'])
            ->addText('mala_1_naslov', ['label' => 'Naslov'])
            ->addTextarea('mala_1_opis', ['label' => 'Opis', 'rows' => 2])
            ->addText('mala_1_features', [
                'label' => 'Kratke oznake',
                'instructions' => 'Npr: Kuhinja, Trpezarija',
            ])

            ->addMessage('Mala slika 2', 'Vertikalna fotografija saune.')
            ->addImage('mala_2_slika', ['label' => 'Slika', 'return_format' => 'array', 'preview_size' => 'medium'])
            ->addText('mala_2_badge', ['label' => 'Badge (gore levo)'])
            ->addText('mala_2_naslov', ['label' => 'Naslov'])
            ->addTextarea('mala_2_opis', ['label' => 'Opis', 'rows' => 2])
            ->addText('mala_2_features', [
                'label' => 'Kratke oznake',
                'instructions' => 'Npr: Finska sauna',
            ]);

        return $block->build();
    }
}