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
        return null;
    }
};
