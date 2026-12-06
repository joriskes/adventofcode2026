<?php

class Light {
    public array $links = [];
    public function __construct(public $id)
    {

    }


}

return new class {
    public function part1(string $input): mixed
    {
        $lights = [];
        $lines = array_map('trim', explode("\n", $input));
        foreach ($lines as $line) {
            [$light, $links] = explode("-", $line);
            if (!isset($lights[$light])) {
                $lights[$light] = new Light($light);
            }
            $links = explode(",", $links);
            foreach ($links as $link) {
                if (!isset($lights[$link])) {
                    $lights[$link] = new Light($link);
                }
                $lights[$light]->links[] = $link;
                $lights[$link]->links[] = $light;
            }
        }

        // Idea: note a distance from the shortest path to a 3 / 2 linker,
        // the one with this highest number is the center one

        return null;
    }

    public function part2(string $input): mixed
    {
        return null;
    }
};
