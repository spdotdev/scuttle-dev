@extends('scuttle::layout')

@section('title', 'Which PHP version are you running? A ten-minute check')
@section('crumb', 'PHP version check')
@section('description', 'Which PHP version do you run, and until when does it get security fixes? A ten-minute check with dates from php.net, and what a Health Plan does next.')
@section('canonical', 'https://scuttle.dev/php-check')

@php
use Spdotdev\ScuttleDev\Facts;
// The table and the three answers follow the dates in Facts::PHP_SUPPORT: an ended series drops out by itself.
$rows = Facts::supported();
$series = array_map('strval', array_keys($rows));
$first = $series[0];
$firstEnd = $rows[$first][2];
$rest = array_slice($series, 1);
$list = fn (string $or): string => count($rest) > 1 ? implode(', ', array_slice($rest, 0, -1)).' '.$or.' '.end($rest) : ($rest[0] ?? $first);
$soon = now('Europe/Amsterdam')->diffInDays($firstEnd) < 180;
$nl = [
    'pc_l' => 'PHP-versiecheck',
    'pc_h' => 'Welke PHP-versie draait je systeem, en tot wanneer krijgt die beveiligingsupdates?',
    'pc_lead' => 'Een check van tien minuten die je zelf kunt doen, met de data van php.net. Maakt het antwoord je ongerust, dan zet een Health Plan het om in een plan: twee dagen, alleen lezen, EUR 1.440 excl. btw, vaste prijs.',
    'pc_b1' => 'Plan een gesprek over een Health Plan',
    'pc_b2' => 'Zo ziet het rapport eruit',
    'pc_t_h' => 'De versies die vandaag ondersteund worden',
    'pc_t_p' => 'Bron: <a href="https://www.php.net/supported-versions.php" rel="noopener">php.net/supported-versions.php</a>, gelezen op 26 december 2026. Een versie die hier niet in staat, krijgt geen beveiligingsupdates meer.',
    'pc_th0' => 'Versie', 'pc_th1' => 'Uitgebracht', 'pc_th2' => 'Actieve support tot', 'pc_th3' => 'Beveiligingsupdates tot',
    'pc_s_h' => 'Check de jouwe in tien minuten',
    'pc_s1' => 'Vraag het de server. Draai `php -v` op de opdrachtregel en kijk wat de website zelf gebruikt: de versie op een phpinfo-pagina kan afwijken van die op de opdrachtregel (php-fpm tegenover CLI). Haal zo\'n pagina daarna weer weg.',
    'pc_s2' => 'Lees composer.json. De regel require.php zegt wat de code verwacht; composer.lock laat zien wat er echt is geïnstalleerd.',
    'pc_s3' => 'Draai `composer audit`. Het toont geïnstalleerde pakketten met bekende beveiligingsmeldingen (Composer 2.4 en nieuwer).',
    'pc_s4' => 'Draai `composer outdated --direct`. Het toont welke directe afhankelijkheden achterlopen.',
    'pc_s5' => 'Zoek je framework op (Laravel, Symfony, Phalcon of wat je ook draait) op de eigen supportpagina en noteer tot wanneer jouw hoofdversie fixes krijgt.',
    'pc_s6' => 'Vraag wanneer een back-up voor het laatst is teruggezet, niet wanneer hij is gemaakt.',
    'pc_m_h' => 'Wat het antwoord betekent',
    'pc_m1' => "Ouder dan $first: geen beveiligingsupdates meer. Plan een upgrade, in stappen en met een terugweg per stap.",
    'pc_m2' => "$first: beveiligingsupdates tot en met ".Facts::day($firstEnd, 'nl', true).'. '.($soon ? 'Dat is binnenkort, dus plan de upgrade nu.' : 'Plan de upgrade in dat jaar, niet in de laatste maand.'),
    'pc_m3' => $list('of').': ondersteund. Kijk dan naar de afhankelijkheden, want de zwakke plek is meestal een pakket en niet PHP zelf.',
    'pc_p_h' => 'Van antwoord naar plan',
    'pc_p' => 'Een Health Plan legt runtime, database en framework naast hun officiële einddata, zoekt afhankelijkheden met bekende kwetsbaarheden, kijkt hoe geheimen worden beheerd en waar wijzigen riskant is, en eindigt in een schriftelijk plan in stappen met uren per punt. Twee dagen, alleen lezen, vaste prijs EUR 1.440 excl. btw (16 uur × EUR 90). Een gratis introgesprek gaat vooraf.',
    'pc_p_a' => 'Wat het dekt en wat het kost',
    'pc_p_b' => 'Een voorbeeldrapport',
    'pc_w_h' => 'Wie dit schrijft',
    'pc_w' => 'Stanislav Plotnikov, senior developer en solution architect in Eindhoven. Ik programmeer sinds 2008, eerst PHP. Scuttle Development bestaat sinds december 2024, KvK 96040947. Je praat met degene die het werk doet.',
    'pc_w_a' => 'Meer over mij en hoe ik werk',
    'pc_c_h' => 'Wil je dat ik ernaar kijk?',
    'pc_c_p' => 'Vertel me welke versie je draait en wat er pijn doet. Ik reageer binnen één werkdag met een eerste mening, gratis.',
    'pc_c_b' => 'Plan een gesprek',
];
foreach (array_values($rows) as $i => $d) {
    foreach ($d as $j => $date) {
        $nl["pc_d$i$j"] = Facts::day($date, 'nl');
    }
}
@endphp

@section('content')
<article class="wrap page">
  <span class="lbl dot" data-i="pc_l">PHP version check</span>
  <h1 data-i="pc_h">Which PHP version is your system running, and until when does it get security fixes?</h1>
  <p class="lead" data-i="pc_lead">A ten-minute check you can run yourself, with the dates from php.net. If the answer worries you, a Health Plan turns it into a plan: two days, read-only, EUR 1,440 excl. VAT, fixed.</p>
  <div class="cta" style="display:flex;gap:10px;flex-wrap:wrap;margin-top:22px">
    <a class="btn" href="{{ config('scuttle-dev.booking_url') }}" data-i="pc_b1" data-sda-event="Contact button click">Book a call about a Health Plan</a>
    <a class="btn o" href="{{ route('scuttle.health-plan.sample') }}" data-i="pc_b2">See what the report looks like</a>
  </div>

  <h2 data-i="pc_t_h">The versions that are supported today</h2>
  <div class="mtable" tabindex="0" role="region" aria-label="Supported PHP versions">
    <table class="tbl">
      <thead><tr><th data-i="pc_th0">Version</th><th data-i="pc_th1">Released</th><th data-i="pc_th2">Active support until</th><th data-i="pc_th3">Security fixes until</th></tr></thead>
      <tbody>
        @foreach($rows as $v => $d)
        <tr><td>{{ $v }}</td>@foreach($d as $j => $date)<td data-i="pc_d{{ $loop->parent->index }}{{ $j }}">{{ Facts::day($date) }}</td>@endforeach</tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <p data-i="pc_t_p">Source: <a href="https://www.php.net/supported-versions.php" rel="noopener">php.net/supported-versions.php</a>, read on 26 December 2026. A version that is not in this table no longer gets security fixes.</p>

  <h2 data-i="pc_s_h">Check yours in ten minutes</h2>
  <ol>
    <li data-i="pc_s1">Ask the server. Run <code>php -v</code> on the command line, and look at what the website itself uses: the version on a phpinfo page can differ from the command line (php-fpm against CLI). Remove such a page afterwards.</li>
    <li data-i="pc_s2">Read composer.json. The <code>require.php</code> line says what the code expects; composer.lock shows what is really installed.</li>
    <li data-i="pc_s3">Run <code>composer audit</code>. It lists installed packages with known security advisories (Composer 2.4 and newer).</li>
    <li data-i="pc_s4">Run <code>composer outdated --direct</code>. It shows which direct dependencies are behind.</li>
    <li data-i="pc_s5">Look up your framework (Laravel, Symfony, Phalcon or whatever you run) on its own support page and note until when your major version gets fixes.</li>
    <li data-i="pc_s6">Ask when a backup was last restored, not when it was made.</li>
  </ol>

  <h2 data-i="pc_m_h">What the answer means</h2>
  <ul>
    <li data-i="pc_m1">Older than {{ $first }}: no security fixes any more. Plan an upgrade, in steps and with a way back for each step.</li>
    <li data-i="pc_m2">{{ $first }}: security fixes up to and including {{ Facts::day($firstEnd, 'en', true) }}. {{ $soon ? 'That is soon, so plan the upgrade now.' : 'Plan the upgrade within that year, not in its last month.' }}</li>
    <li data-i="pc_m3">{{ $list('or') }}: supported. Then look at the dependencies, because the weak spot is usually a package and not PHP itself.</li>
  </ul>

  <h2 data-i="pc_p_h">From the answer to a plan</h2>
  <p data-i="pc_p">A Health Plan lays the runtime, the database and the framework next to their official end-of-life dates, finds dependencies with known vulnerabilities, looks at how secrets are handled and where changing the code is risky, and ends in a written plan in steps with hours per item. Two days, read-only, fixed price EUR 1,440 excl. VAT (16 hours × EUR 90). A free intro call comes first.</p>
  <p><a href="{{ route('scuttle.health-plan') }}" data-i="pc_p_a">What it covers and what it costs</a> · <a href="{{ route('scuttle.health-plan.sample') }}" data-i="pc_p_b">A sample report</a></p>

  <div class="callout who" role="note">
    <img src="{{ secure_asset('vendor/scuttle/portrait.jpg') }}" alt="Stanislav Plotnikov" width="72" height="72" loading="lazy" decoding="async">
    <div>
      <h2 data-i="pc_w_h">Who writes this</h2>
      <p data-i="pc_w">Stanislav Plotnikov, senior developer and solution architect in Eindhoven. I have been programming since 2008, PHP first. Scuttle Development exists since December 2024, KvK 96040947. You talk to the person who does the work.</p>
      <p><a href="{{ route('scuttle.company') }}" data-i="pc_w_a">More about me and how I work</a></p>
    </div>
  </div>

  <h2 data-i="pc_c_h">Want me to look at it?</h2>
  <p data-i="pc_c_p">Tell me which version you run and what hurts. I reply within one working day with a first opinion, free.</p>
  <p><a class="btn" href="{{ config('scuttle-dev.booking_url') }}" data-i="pc_c_b" data-sda-event="Contact button click">Book a call</a></p>
</article>
@endsection

@push('nl')
<script>
Object.assign(window.SCUTTLE_NL.t, @json(collect($nl)->map(fn ($v) => preg_replace('/`([^`]+)`/', '<code>$1</code>', $v))->all()));
</script>
@endpush
