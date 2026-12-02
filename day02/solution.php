<?php

return new class {
    const PATTERN = ['r','o','y','g','b','v'];
    private function calcDist($dist, $toChar) {
        do {
            $dist++;
        } while(self::PATTERN[$dist % count(self::PATTERN)] !== $toChar);
        return $dist;
    }

    public function part1(string $input): int
    {
        $dist = 0;
        for($i=0; $i<strlen($input); $i++) {
            $dist = $this->calcDist($dist, $input[$i]);
        }
        return $dist;
    }

    public function part2(string $input): int
    {
        $dist = 0;
        $in = str_split($input);
        $searchOffset = 0;
        while(count($in)) {
            // Flipping it around: search for the same char or, stepping reversely through the set until found
            $charToFind = self::PATTERN[(($dist - $searchOffset) % count(self::PATTERN))];
            $foundCharIndex = array_search($charToFind, $in);

            if($foundCharIndex !== false) {
                // Found, pull it out the set, reset search, add to dist
                array_splice($in, $foundCharIndex, 1);
                $searchOffset=0;
                $dist = $this->calcDist($dist, $charToFind);
            } else {
                // Not found, previous char
                $searchOffset++;
            }
        }

        return $dist;
    }
};
