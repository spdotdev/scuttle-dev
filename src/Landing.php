<?php

namespace Spdotdev\ScuttleDev;

/**
 * The two pages for what a buyer types into a search engine. Every sentence is [English, Dutch].
 * Only facts that already stand elsewhere on the site (Catalog, company page) may be used here.
 */
final class Landing
{
    /**
     * @return array<string, array{crumb:array{0:string,1:string}, title:array{0:string,1:string}, description:array{0:string,1:string}, h:array{0:string,1:string}, lead:array{0:string,1:string}, blocks:list<array{h:array{0:string,1:string}, ordered:bool, items:list<array{0:string,1:string}>}>, cta:array{h:array{0:string,1:string}, p:array{0:string,1:string}}}>
     */
    public static function all(): array
    {
        return [
            'laravel-developer' => [
                'crumb' => ['Freelance Laravel developer', 'Freelance Laravel-developer'],
                'title' => ['Freelance Laravel developer in Eindhoven', 'Freelance Laravel-developer inhuren in Eindhoven'],
                'description' => [
                    'Hire a senior Laravel and PHP developer: EUR 90 per hour excl. VAT, on site in the Eindhoven region or remote. In your team, or a project per milestone.',
                    'Een senior Laravel- en PHP-developer inhuren: EUR 90 per uur excl. btw, op locatie in de regio Eindhoven of op afstand. In je team of per mijlpaal.',
                ],
                'h' => ['Freelance developer for Laravel and PHP', 'Freelance developer voor Laravel en PHP'],
                'lead' => [
                    'I am Stanislav Plotnikov, senior developer in Eindhoven, programming since 2008 and in PHP first. I work in existing Laravel applications and build new ones. EUR 90 per hour excl. VAT, on site in the Eindhoven region and remote everywhere else.',
                    'Ik ben Stanislav Plotnikov, senior developer in Eindhoven. Ik programmeer sinds 2008, eerst PHP. Ik werk in bestaande Laravel-applicaties en bouw nieuwe. EUR 90 per uur excl. btw, op locatie in de regio Eindhoven en op afstand daarbuiten.',
                ],
                'blocks' => [
                    ['h' => ['What you can hire me for', 'Waarvoor je me kunt inhuren'], 'ordered' => false, 'items' => [
                        ['<b>Features in an existing application.</b> Laravel, Filament, MySQL or PostgreSQL, with tests around what already works.', '<b>Functies in een bestaande applicatie.</b> Laravel, Filament, MySQL of PostgreSQL, met tests rond wat al werkt.'],
                        ['<b>Connections with other systems.</b> APIs, webhooks and queues. See <a href="/services/integrations">System Integration</a>.', '<b>Koppelingen met andere systemen.</b> API\'s, webhooks en queues. Zie <a href="/services/integrations">System Integration</a>.'],
                        ['<b>Upgrades.</b> An older PHP or Laravel version to a supported one, in steps. See <a href="/services/modernization">Modernization</a>.', '<b>Upgrades.</b> Een oudere PHP- of Laravel-versie naar een versie met support, in stappen. Zie <a href="/services/modernization">Modernization</a>.'],
                        ['<b>AI in a Laravel application.</b> An agent that prepares the work, and a person who approves it. See <a href="/services/ai-integration">AI Agents and Skills</a>.', '<b>AI in een Laravel-applicatie.</b> Een agent die het werk voorbereidt, en een mens die het goedkeurt. Zie <a href="/services/ai-integration">AI Agents and Skills</a>.'],
                    ]],
                    ['h' => ['Three ways to work together', 'Drie manieren om samen te werken'], 'ordered' => false, 'items' => [
                        ['<b>In your team, by the hour.</b> Your repository, your way of working, your board.', '<b>In je team, per uur.</b> Jouw repository, jouw manier van werken, jouw bord.'],
                        ['<b>A project, per milestone.</b> Each milestone has its own scope and price before it starts.', '<b>Een project, per mijlpaal.</b> Elke mijlpaal heeft een eigen scope en prijs voordat hij begint.'],
                        ['<b>A block of hours every month.</b> For an application that has to keep running, from 8 hours, EUR 720 a month excl. VAT. See the <a href="/services/maintenance-plan">Maintenance Plan</a>.', '<b>Elke maand een blok uren.</b> Voor een applicatie die moet blijven draaien, vanaf 8 uur, EUR 720 per maand excl. btw. Zie het <a href="/services/maintenance-plan">Maintenance Plan</a>.'],
                    ]],
                    ['h' => ['What you can check before you write', 'Wat je kunt nakijken voordat je schrijft'], 'ordered' => false, 'items' => [
                        ['My public code is on <a href="https://github.com/spdotdev" rel="noopener">GitHub</a>, including this website, a Laravel package with its tests.', 'Mijn openbare code staat op <a href="https://github.com/spdotdev" rel="noopener">GitHub</a>, ook deze website, een Laravel-package met de tests erbij.'],
                        ['A move from Phalcon to Laravel while the customers kept working: <a href="/case-studies/phalcon-to-laravel">the case study</a>.', 'Een overstap van Phalcon naar Laravel terwijl de klanten bleven werken: <a href="/case-studies/phalcon-to-laravel">de casestudy</a>.'],
                        ['Scuttle Development is registered under KvK 96040947. I speak Dutch, English and Russian, and a mutual NDA is available before you share details.', 'Scuttle Development staat ingeschreven onder KvK 96040947. Ik spreek Nederlands, Engels en Russisch, en een wederzijdse geheimhouding kan voordat je details deelt.'],
                    ]],
                ],
                'cta' => [
                    'h' => ['Do you have Laravel work waiting?', 'Heb je Laravel-werk liggen?'],
                    'p' => ['Tell me what the application does, which version it runs and when you want to start. The first call takes thirty minutes and is free.', 'Vertel me wat de applicatie doet, welke versie er draait en wanneer je wilt beginnen. Het eerste gesprek duurt dertig minuten en is gratis.'],
                ],
            ],
            'existing-application' => [
                'crumb' => ['Taking over an application', 'Applicatie overnemen'],
                'title' => ['A developer to take over your PHP application', 'Bestaande PHP-applicatie laten overnemen'],
                'description' => [
                    'Your developer or agency stopped and the PHP application has to keep running. How I take it over: two days of reading, a written plan, then small releases.',
                    'Je developer of bureau is gestopt en de PHP-applicatie moet blijven draaien. Zo neem ik het over: twee dagen lezen, een plan op papier, dan kleine releases.',
                ],
                'h' => ['Your developer has left. The application has to keep running.', 'Je developer is weg. De applicatie moet blijven draaien.'],
                'lead' => [
                    'A PHP application that somebody else built can be taken over. I read it first, write down how it works and what needs attention, and then change it in small steps. You keep using it the whole time.',
                    'Een PHP-applicatie die iemand anders heeft gebouwd, kan worden overgenomen. Ik lees eerst de code, schrijf op hoe alles werkt en wat aandacht vraagt, en breng daarna wijzigingen aan in kleine stappen. Jij kunt al die tijd gewoon doorwerken.',
                ],
                'blocks' => [
                    ['h' => ['How I take it over', 'Zo neem ik het over'], 'ordered' => true, 'items' => [
                        ['<b>A free call of thirty minutes.</b> What it does, who uses it and what is going wrong now.', '<b>Een gratis gesprek van dertig minuten.</b> Wat de applicatie doet, wie ermee werkt en wat er nu misgaat.'],
                        ['<b>Two days of reading, nothing changed.</b> The <a href="/health-plan">Health Plan</a>, fixed price EUR 1,440 excl. VAT: the versions, the risks, and a plan in steps with hours per item. The report is yours, also if somebody else does the work.', '<b>Twee dagen lezen, niets gewijzigd.</b> Het <a href="/health-plan">Health Plan</a>, vaste prijs EUR 1.440 excl. btw: de versies, de risico\'s en een plan in stappen met uren per punt. Het rapport is van jou, ook als iemand anders het werk doet.'],
                        ['<b>The first small release.</b> Tests around the current behaviour, one change, and a way back.', '<b>De eerste kleine release.</b> Tests rond het huidige gedrag, één wijziging en een weg terug.'],
                        ['<b>Keeping it running.</b> Patches, monitoring, backups and small changes from a monthly block of hours, from EUR 720 a month excl. VAT. See the <a href="/services/maintenance-plan">Maintenance Plan</a>.', '<b>Draaiend houden.</b> Patches, monitoring, back-ups en kleine wijzigingen uit een maandelijks blok uren, vanaf EUR 720 per maand excl. btw. Zie het <a href="/services/maintenance-plan">Maintenance Plan</a>.'],
                    ]],
                    ['h' => ['What I need from you', 'Wat ik van je nodig heb'], 'ordered' => false, 'items' => [
                        ['The source code, or access to the server it runs on.', 'De broncode, of toegang tot de server waarop de applicatie draait.'],
                        ['Who holds the domain name, the hosting and the backups. If you do not know, I find that out first.', 'Wie de domeinnaam, de hosting en de back-ups beheert. Weet je dat niet, dan zoek ik dat als eerste uit.'],
                        ['One person who knows what the application should do.', 'Eén persoon die weet wat de applicatie hoort te doen.'],
                    ]],
                    ['h' => ['Questions and answers', 'Vragen en antwoorden'], 'ordered' => false, 'items' => [
                        ['<b>There is no documentation. Is that a problem?</b> No. I write it while I read, and it ends up in your repository.', '<b>Er is geen documentatie. Is dat een probleem?</b> Nee. Die schrijf ik terwijl ik de code lees, en je vindt die daarna in je eigen repository.'],
                        ['<b>Does it have to be rebuilt?</b> That needs a look before I can answer it. When a part has to go, I replace that part while the rest stays in use.', '<b>Moet alles opnieuw worden gebouwd?</b> Daar moet ik eerst naar kijken voordat ik het kan zeggen. Als een deel weg moet, vervang ik dat deel terwijl de rest in gebruik blijft.'],
                        ['<b>It runs on an old PHP version.</b> The <a href="/php-check">PHP version check</a> shows in ten minutes until when yours gets security fixes. The upgrade itself is <a href="/services/modernization">Modernization</a>.', '<b>De applicatie draait op een oude PHP-versie.</b> De <a href="/php-check">PHP-versiecheck</a> laat in tien minuten zien tot wanneer jouw versie beveiligingsupdates krijgt. De upgrade zelf is <a href="/services/modernization">Modernization</a>.'],
                        ['<b>Is it only Laravel?</b> No. I also work with Symfony, Phalcon and applications without a known framework.', '<b>Is het alleen Laravel?</b> Nee. Ik werk ook met Symfony, Phalcon en applicaties zonder bekend framework.'],
                    ]],
                ],
                'cta' => [
                    'h' => ['Which application has nobody looking after it?', 'Voor welke applicatie zorgt nu niemand?'],
                    'p' => ['Tell me what it does and what you know about it. I reply within one working day with the first step I would take, free.', 'Vertel me wat de applicatie doet en wat je erover weet. Ik reageer binnen één werkdag met de eerste stap die ik zou nemen, gratis.'],
                ],
            ],
        ];
    }

    /** @return array<string, string> the Dutch text per data-i key of one page */
    public static function dutch(string $slug): array
    {
        $p = self::all()[$slug];
        $nl = ['ld_l' => $p['crumb'][1], 'ld_h' => $p['h'][1], 'ld_lead' => $p['lead'][1], 'ld_b1' => 'Plan een gesprek', 'ld_b2' => 'Bekijk de prijzen', 'ld_c_h' => $p['cta']['h'][1], 'ld_c_p' => $p['cta']['p'][1], 'ld_c_b' => 'Plan een gesprek'];
        foreach ($p['blocks'] as $i => $b) {
            $nl["ld_s$i"] = $b['h'][1];
            foreach ($b['items'] as $j => $item) {
                $nl["ld_s{$i}_$j"] = $item[1];
            }
        }

        return $nl;
    }
}
