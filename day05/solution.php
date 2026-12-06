<?php

return new class {
    private function run($instruction, $displayed)
    {
        // [A]
        if(preg_match('/^[0-9]+$/', $instruction)) {
            return intval($displayed.$instruction);
        }
        // [*A]
        if(preg_match('/^\*[0-9]+$/', $instruction)) {
            return $displayed*intval(str_replace('*','',$instruction));
        }
        // [/A]
        if(preg_match('/^\/[0-9]+$/', $instruction)) {
            return floor($displayed/intval(str_replace('/','',$instruction)));
        }
        // [A->B]
        if(preg_match('/^[0-9]+->[0-9]+$/', $instruction)) {
            [$from, $to] = explode('->', $instruction);
            return intval(str_replace($from,$to,$displayed));
        }
        // [oct]
        if(preg_match('/^oct$/', $instruction)) {
            return intval(decoct($displayed));
        }
        // [bksp]
        if(preg_match('/^bksp$/', $instruction)) {
            return intval(substr($displayed, 0, -1));
        }
        echo "Unknown instruction";
        return $displayed;
    }

    private function buildAllOptionsFrom($availableInstructions, $length, $list = [])
    {
        if (count($list) === $length) {
            return [$list];
        }

        $options = [];

        foreach ($availableInstructions as $item) {
            $nextPath = [...$list, $item];
            $subResults = $this->buildAllOptionsFrom($availableInstructions, $length, $nextPath);
            $options = array_merge($options, $subResults);
        }

        return $options;
    }

    public function part1(string $input): mixed
    {
        $line = trim($input);
        preg_match_all('/\[([^\]]+)\]\s*/', $line, $matches);
        $availableInstructions = $matches[1];

        $allOptions = [
            ...$this->buildAllOptionsFrom($availableInstructions, 1),
            ...$this->buildAllOptionsFrom($availableInstructions, 2),
            ...$this->buildAllOptionsFrom($availableInstructions, 3),
        ];

        $found = [];
        foreach($allOptions as $option) {
            $s = 0;
            foreach ($option as $instruction) {
                $s = $this->run($instruction,$s);
            }
            if($s > 0 && !in_array($s, $found)) {
                $found[] = $s;
            }
        }
        return intval(array_sum($found));
    }

    public function part2(string $input): mixed
    {
        return null;
    }
};
