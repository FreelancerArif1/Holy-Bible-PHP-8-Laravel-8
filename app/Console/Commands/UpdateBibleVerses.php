<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateBibleVerses extends Command
{
    protected $signature = 'bible:update';
    protected $description = 'Update Bible verses from JSON file';







    public function handle()
    {
        $path = public_path('assets/files/bible.json');
        $json = file_get_contents($path);
        // Remove UTF-8 BOM if present
        $json = preg_replace('/^\xEF\xBB\xBF/', '', $json);
        $data = json_decode($json, true);
        if ($data === null) {
            dd("Failed to decode JSON. Error: " . json_last_error_msg());
        }
        $bookMap = [
            10  => 'Gen',
            20  => 'Ex',
            30  => 'Lev',
            40  => 'Num',
            50  => 'Deut',
            60  => 'Ios',
            70  => 'Jud',
            80  => 'Rut',
            90  => '1Sam',
            100 => '2Sam',
            110 => '1Reg',
            120 => '2Reg',
            130 => '1Cron',
            140 => '2Cron',
            150 => 'Ezra',
            160 => 'Neem',
            190 => 'Este',
            220 => 'Iov',
            230 => 'Ps',
            240 => 'Prov',
            250 => 'Ecle',
            260 => 'Cant',
            290 => 'Isaia',
            300 => 'Iere',
            310 => 'Plang',
            330 => 'Ezec',
            340 => 'Dan',
            350 => 'Osea',
            360 => 'Ioel',
            370 => 'Amos',
            380 => 'Obad',
            390 => 'Iona',
            400 => 'Mica',
            410 => 'Naum',
            420 => 'Haba',
            430 => 'Tefa',
            440 => 'Haga',
            450 => 'Zaha',
            460 => 'Male',
            470 => 'Mate',
            480 => 'Marcu',
            490 => 'Luca',
            500 => 'Ioan',
            510 => 'Fapte',
            520 => 'Roma',
            530 => '1Cori',
            540 => '2Cori',
            550 => 'Galat',
            560 => 'Efes',
            570 => 'Filip',
            580 => 'Colos',
            590 => '1Tes',
            600 => '2Tes',
            610 => '1Tim',
            620 => '2Tim',
            630 => 'Tit',
            640 => 'Film',
            650 => 'Evrei',
            660 => 'Iacov',
            670 => '1Pet',
            680 => '2Pet',
            690 => '1Ioan',
            700 => '2Ioan',
            710 => '3Ioan',
            720 => 'Iuda',
            730 => 'Apoc',
        ];

        // DB UPDATE BY JSON FILE START 
        $allBookmarks = collect($data['categories'])
            ->pluck('bookmarks')
            ->flatten(1)
            ->filter(fn($bookmark) => isset($bookMap[$bookmark['bookNumber']]))
            ->values()
            ->all();
        collect($allBookmarks)->chunk(500)->each(function ($chunk) use ($bookMap) {
            $casesText = [];
            $casesCreated = [];
            $casesUpdated = [];
            $ids = [];
            foreach ($chunk as $bookmark) {
                if (!isset($bookMap[$bookmark['bookNumber']])) continue;
                $book    = $bookMap[$bookmark['bookNumber']];
                $chapter = $bookmark['endChapterNumber'];
                $verse   = $bookmark['endVerseNumber'];
                $key     = "{$book}-{$chapter}-{$verse}";
                $ids[]   = $key;
                $pdo = DB::getPdo();
                $desc = trim($bookmark['description']);
                $desc = html_entity_decode($desc, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $desc = preg_replace('/<\/n>\s*<n>/', '', $desc);
                $casesText[]    = "WHEN book = {$pdo->quote($book)} AND chapter = {$chapter} AND verse = {$verse} THEN "
                    . $pdo->quote('<p>' . $desc . '</p>');

                $casesCreated[] = "WHEN book = {$pdo->quote($book)} AND chapter = {$chapter} AND verse = {$verse} THEN "
                    . $pdo->quote($bookmark['dateCreated']);

                $casesUpdated[] = "WHEN book = {$pdo->quote($book)} AND chapter = {$chapter} AND verse = {$verse} THEN "
                    . $pdo->quote($bookmark['dateModified']);
            }
            if (empty($ids)) return;
            $query = "
                    UPDATE verse
                    SET 
                        text = CASE " . implode(' ', $casesText) . " END,
                        created_at = CASE " . implode(' ', $casesCreated) . " END,
                        updated_at = CASE " . implode(' ', $casesUpdated) . " END
                    WHERE lang = 'ro'
                    AND CONCAT(book, '-', chapter, '-', verse) IN ('" . implode("','", $ids) . "')
                ";

            DB::statement($query);
        });
        // DB UPDATE BY JSON FILE END 


        // SET CLASS BY SPECIAL TAG START 
        DB::statement("UPDATE verse SET text = REPLACE(
                REPLACE(text, '<e>', '<span class=\"Text_important\">'),
                '</e>', '</span>'
            )
        ");
        DB::statement(" UPDATE verse SET text = REPLACE(
                REPLACE(text, '<n><i>', '<span class=\"Cuvant_adaugat_inclinat\">'),
                '</e>', '</span>'
            )
        ");
        DB::statement("UPDATE verse SET text = REPLACE(text, '<n></n>', '')");
        DB::statement("UPDATE verse SET text = REPLACE(text, '<n></>', '')");
        DB::statement("UPDATE verse SET text = REPLACE(text, '-', '-')");

        $verses = DB::table('verse')->where(function ($q) {
            $q->where('text', 'like', '%<n>%')
                ->orWhere('text', 'like', '%<i>%');
        })->select('id', 'text')->get();

        foreach ($verses as $verse) {
            $updatedText = preg_replace_callback(
                '/<n[^>]*>(.*?)<(\/?n|n)>/si',
                function ($matches) {
                    $inner = trim($matches[1]);
                    if ($inner === '') {
                        return '';
                    }

                    if (preg_match('/[()]/', $inner)) {
                        if (preg_match('/\d/', $inner)) {
                            // Remove parentheses for Referinta
                            $inner = str_replace(['(', ')'], '', $inner);
                            return '<span class="Referinta">' . $inner . '</span>';
                        } else {
                            return '<span class="Sinonim">' . $inner . '</span>';
                        }
                    } else {
                        return '<span class="Cuvant_adaugat">' . $inner . '</span>';
                    }
                },
                $verse->text
            );

            $updatedText = preg_replace('/<n[^>]*>(.*?)<\/n>/si', '$1', $updatedText);
            $updatedText = preg_replace('/<i[^>]*>(.*?)<\/i>/si', '$1', $updatedText);
            $updatedText = preg_replace('/<n[^>]*>/i', '', $updatedText);
            $updatedText = preg_replace('/<n[^>]*>(.*?)<\/>/si', '$1', $updatedText);
            $updatedText = str_replace(['<n></>', '<n></n>'], '', $updatedText);
            $trimmed = trim($updatedText);
            if (!preg_match('/^\s*<p[^>]*>[\s\S]*<\/p>\s*$/i', $trimmed)) {
                $updatedText = '<p>' . $trimmed . '</p>';
            }
            if ($updatedText !== $verse->text) {
                DB::table('verse')->where('id', $verse->id)->update(['text' => $updatedText]);
            }
        }
        //$this->info('Bible verses updated successfully!');
        $this->info(true);
    }
}
