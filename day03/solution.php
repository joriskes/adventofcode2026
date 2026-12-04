<?php

return new class {
    private array $rows;

    private function treeAtCoord(int $x, $y): bool
    {
        if ($x < 0 || $y < 0) {
            return false;
        }
        if ($y >= count($this->rows) || $x >= strlen($this->rows[$y])) {
            return false;
        }
        return $this->rows[$y][$x] == '#';
    }

    public function part1(string $input): mixed
    {
        $this->rows = array_map('trim', explode("\n", $input));
        $l = strlen($this->rows[0]);
        $count = 0;
        for ($y = 0; $y < count($this->rows); $y++) {
            for ($x = 0; $x < $l; $x++) {
                if ($this->treeAtCoord($x, $y)) {
                    for ($i = $x + 1; $i < $l; $i++) {
                        if ($this->treeAtCoord($i, $y)) {
                            $space = $i - $x;
                            if ($y + $space < count($this->rows)) {
                                if ($this->treeAtCoord($x, $y + $space) && $this->treeAtCoord($i, $y + $space)) {
                                    $count++;
                                }
                            }
                        }
                    }
                }
            }
        }

        return $count;
    }

    public function part2(string $input): mixed
    {
        $this->rows = array_map('trim', explode("\n", $input));
        $height = count($this->rows);
        $width = strlen($this->rows[0]);
        $count = 0;

        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                if ($this->treeAtCoord($x, $y)) {
                    for ($dx = 1; $dx < $width; $dx++) {
                        for ($dy = 0; $dy < $height; $dy++) {
                            if ($y + $dx + $dy >= $height) {
                                break;
                            }

                            if (
                                $this->treeAtCoord($x + $dx, $y + $dy) &&
                                $this->treeAtCoord($x - $dy, $y + $dx) &&
                                $this->treeAtCoord($x + $dx - $dy, $y + $dy + $dx)
                            ) {
                                $count++;
                            }
                        }
                    }
                }
            }
        }

        return $count;
    }
};
