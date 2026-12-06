<?php

return new class {
    private array $runCache = [];

    private function limitDisplayed($beforeDisplayed, $newDisplayed, $maxDisplayed = 4)
    {
        return strlen($newDisplayed) > $maxDisplayed ? $beforeDisplayed : $newDisplayed;
    }

    private function runCached($instructions)
    {
        $s = 0;
        $depth = 0;
        $key = '';
        foreach ($instructions as $instruction) {
            $key.=$instruction.'_';
            $depth++;
            if ($depth > 2 && isset($this->runCache[$key])) {
                return $this->runCache[$key];
            }

            $s = $this->run($instruction, $s);
            if ($depth > 2) {
                $this->runCache[$key] = $s;
            }
        }
        return $s;
    }

    private function run($instruction, $displayed, $maxDisplayed = 4)
    {
        // [A]
        if(preg_match('/^[0-9]+$/', $instruction)) {
            return $this->limitDisplayed($displayed, intval($displayed.$instruction), $maxDisplayed);
        }
        // [*A]
        if(preg_match('/^\*[0-9]+$/', $instruction)) {
            return $this->limitDisplayed($displayed, $displayed*intval(str_replace('*','',$instruction)), $maxDisplayed);
        }
        // [/A]
        if(preg_match('/^\/[0-9]+$/', $instruction)) {
            return $this->limitDisplayed($displayed, intval(floor($displayed/intval(str_replace('/','',$instruction)))), $maxDisplayed);
        }
        // [A->B]
        if(preg_match('/^[0-9]+->[0-9]+$/', $instruction)) {
            [$from, $to] = explode('->', $instruction);
            return $this->limitDisplayed($displayed, intval(str_replace($from,$to,$displayed)), $maxDisplayed);
        }
        // [oct]
        if(preg_match('/^oct$/', $instruction)) {
            return $this->limitDisplayed($displayed, intval(decoct($displayed)), $maxDisplayed);
        }
        // [bksp]
        if(preg_match('/^bksp$/', $instruction)) {
            return $this->limitDisplayed($displayed, intval(substr($displayed, 0, -1)), $maxDisplayed);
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
            $s = $this->runCached($option);
            if($s > 0 && !in_array($s, $found)) {
                $found[] = $s;
            }
        }
        return intval(array_sum($found));
    }

    public function part2(string $input): mixed
    {
        $line = trim($input);
        preg_match_all('/\[([^\]]+)\]\s*/', $line, $matches);
        $availableInstructions = $matches[1];

        $seen = [0];
        $queue = [0];

        while ($queue) {
            $s = array_shift($queue);
            foreach ($availableInstructions as $instruction) {
                $next = $this->run($instruction, $s);
                if (!in_array($next, $seen)) {
                    $seen[] = $next;
                    $queue[] = $next;
                }
            }
        }

        return intval(array_sum($seen));
    }
};
