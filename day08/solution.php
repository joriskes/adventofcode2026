<?php

return new class {

    private function extend($seed, $step)
    {
        $s = array_reverse(str_split(substr($seed, $step-1, $step)));
        foreach($s as $char) {
            $seed.=$char;
        }
        return $seed;
    }

    public function part1(string $input): mixed
    {
        $lines = array_map('trim', explode("\n", $input));
        $seed = str_replace('Seed: ','', $lines[0]);
        $start = intval(str_replace('Password start: ','', $lines[1]));
        $length = intval(str_replace('Password length: ','', $lines[2]));

        $c = 1;
        while(strlen($seed) < $start + $length) {
            $seed = $this->extend($seed, $c);
            $c++;
        }

        return substr($seed, $start-1, $length);
    }

    public function part2(string $input): mixed
    {
        $lines = array_map('trim', explode("\n", $input));
        $seed = str_replace('Seed: ','', $lines[0]);
        $start = intval(str_replace('Password start: ','', $lines[1]));
        $length = intval(str_replace('Password length: ','', $lines[2]));

        $addedPart2 = 100000000000000;

        // dec:                 1         2         3         4         5
        // char:       12345678901234567890123456789012345678901234567890
        // bigstring:  abcdeacbedccaedebcaecdebcaaccdebcdeaccdebbedeaccde
        // from step:  00000122333444455555666666777777788888888999999999

        // So, each step adds 1 to the length.
        // So step 9 adds up to:
        // echo array_sum(range(1, 9)) + strlen($seed);
        // 45 + 5 = 50

        // The reverse, googled:
        // echo (int) floor((sqrt(8 * 45 + 1) - 1) / 2);

        // Given we need 100000000000000 + 60
        $need = ($start + $addedPart2) - strlen($seed);
        $step = (int) floor((sqrt(8 * $need + 1) - 1) / 2);

        // $step created the string we need
        // Question now is, how to recreate that step and where from to index

        return null;
    }
};
