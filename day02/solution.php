<?php

return new class {
    public function part1(string $input): int
    {
        $dist = 0;
        $pattern = str_split('roygbv');
        for($i=0; $i<strlen($input); $i++) {
            do {
                $dist++;
            } while($pattern[$dist % count($pattern)] !== $input[$i]);
        }
        return $dist;
    }

    public function part2(string $input): int
    {
        return 0;
    }
};
