<?php

class Light {
    /** @param Light[] $links */
    public array $links = [];

    public Light | null $north = null;
    public Light | null $east = null;
    public Light | null $south = null;
    public Light | null $west = null;

    public $x = -1;
    public $y = -1;

    public function __construct(public string $id)
    {

    }

    public function __toString()
    {
        return $this->id;
    }

    public function __debugInfo()
    {
        return [
            'id' => $this->id,
            'north' => isset($this->north) ? $this->north->id : '_',
            'east' => isset($this->east) ? $this->east->id : '_',
            'south' => isset($this->south) ? $this->south->id : '_',
            'west' => isset($this->west) ? $this->west->id : '_',
            'links' => count($this->links)
        ];
    }

    public function setSide(string $s, Light $link) {
        // Remove from links, since it will be directional now
        foreach($this->links as $i=>$l) {
            if($l === $link) {
                unset($this->links[$i]);
                $this->links = array_values($this->links);
            }
        }
        switch ($s) {
            case 'north':
                $this->north = $link;
                if ($link->south !== $this) {
                    $link->setSide('south', $this);
                }
                break;
            case 'east':
                $this->east = $link;
                if ($link->west !== $this) {
                    $link->setSide('west', $this);
                }
                break;
            case 'south':
                $this->south = $link;
                if ($link->north !== $this) {
                    $link->setSide('north', $this);
                }
                break;
            case 'west':
                $this->west = $link;
                if ($link->east !== $this) {
                    $link->setSide('east', $this);
                }
                break;
            default:
                echo "Invalid side $s";
                die();
        }
    }

    public function distTo($s, $sum = 0): int {
        switch ($s) {
            case 'north':
                if(!isset($this->north)) {
                    return 1;
                }
                return 1 + $this->north->distTo($s, $sum);
            case 'east':
                if(!isset($this->east)) {
                    return 1;
                }
                return 1 + $this->east->distTo($s, $sum);
            case 'south':
                if(!isset($this->south)) {
                    return 1;
                }
                return 1 + $this->south->distTo($s, $sum);
            case 'west':
                if(!isset($this->west)) {
                    return 1;
                }
                return 1 + $this->west->distTo($s, $sum);
            default:
                echo "Invalid side $s";
                die();
        }
    }

    public function move($s): Light | null {
        switch ($s) {
            case 'north':
                return $this->north;
            case 'east':
                return $this->east;
            case 'south':
                return $this->south;
            case 'west':
                return $this->west;
        }
        return null;
    }
}

return new class {

    /** @return Light[] */
    private function buildGrid(string $input): array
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
                $lights[$light]->links[] = $lights[$link];
                $lights[$link]->links[] = $lights[$light];
            }
        }

        $corner = null;
        foreach($lights as $l) {
            // Cleanup
            $l->links = array_values(array_unique($l->links));

            // Search for a corner
            if (!isset($corner) && count($l->links) == 2) {
                $corner = $l;
            }
        }

        if($corner == null) {
            die();
        }

        // Top row
        $l = $corner;
        while ($l !== null) {
            if (count($l->links) === 2) {
                if (count($l->links[0]->links) < count($l->links[1]->links)) {
                    $l->setSide('east', $l->links[0]);
                    $l->setSide('south', $l->links[0]);
                } else {
                    $l->setSide('south', $l->links[0]);
                    $l->setSide('east', $l->links[0]);
                }
                $l = $l->east;
            } elseif (count($l->links) === 1) {
                $l->setSide('south', $l->links[0]);
                $l = null;
            } else {
                $l = null;
            }
        }

        // Other rows
        $rowStart = $corner->south;
        while ($rowStart !== null) {
            $l = $rowStart;
            while ($l !== null) {
                // The magic: the top row is filled and has south links
                if ($l->north !== null && $l->north->east !== null && $l->north->east->south !== null) {
                    $l->setSide('east', $l->north->east->south);
                }

                if (count($l->links) === 1) {
                    $l->setSide('south', $l->links[0]);
                }

                $l = $l->east;
            }
            $rowStart = $rowStart->south;
        }

        return $lights;
    }

    public function part1(string $input): mixed
    {
        $lights = $this->buildGrid($input);

        // Lights are loaded and linked, now for the puzzle
        // Find the middle light: The middle light has the longest distance to the edge on all sides
        $totalLights = count($lights);
        $middleDistanceShouldBe = ceil(sqrt($totalLights) / 2);

        foreach($lights as $l) {
            $dists = ['north', 'east', 'south', 'west'];
            while(count($dists) > 0) {
                $s = array_pop($dists);
                $d = $l->distTo($s);
                if ($d != $middleDistanceShouldBe) {
                    continue 2;
                }
            }
            $found = $l;
            break;
        }

        if(!$found) {
            echo "Could not find";
            die();
        }

        return intval($found->id);
    }

    public function part2(string $input): mixed
    {
        $lights = $this->buildGrid($input);

        /**
         * The light with ID 1 goes at coordinates 47,30.
         * The light with ID 2 goes at coordinates 29,59.
         * The light with ID 3 goes at coordinates 56,35.
         */

        foreach($lights as $l) {
            if(intval($l->id) == 1) {
                $l->x = 47;
                $l->y = 30;
                $l1 = $l;
            }
            if(intval($l->id) == 3) {
                $l3 = $l;
            }
        }

        $horiz = ['north','east','south','west'];
        $vert = ['north','east','south','west'];

        $h = null;
        $v = null;


        foreach($horiz as $hS) {
            foreach ($vert as $vS) {
                if($hS != $vS) {
                    $l = $l1;
                    // Try to move to id 3
                    for($x = 47; $x < 56; $x++) {
                        if(isset($l)) {
                            $l = $l->move($hS);
                        }
                    }
                    if(isset($l)) {
                        for($y = 30; $y < 35; $y++) {
                            if(isset($l)) {
                                $l = $l->move($vS);
                            }
                        }
                    }
                    if(isset($l) && $l === $l3) {
                        $h = $hS;
                        $v = $vS;
                        break 2;
                    }

                }
            }
        }

        if(!isset($h) || !isset($v)) {
            echo "No axis found that is correct";
            die();
        }

        // Horizontal positive axis is now in $h
        // Vertical positive axis is now in $v
        $opposites = [
            'north' => 'south',
            'south' => 'north',
            'east'  => 'west',
            'west'  => 'east',
        ];

        $deltas = [
            $h             => [ 1,  0],
            $opposites[$h] => [-1,  0],
            $v             => [ 0,  1],
            $opposites[$v] => [ 0, -1],
        ];

        // BFS starting from $l1 (47, 30)
        $queue = [$l1];
        $visited = [$l1->id => true];

        while (!empty($queue)) {
            $curr = array_shift($queue);

            foreach ($deltas as $dir => [$dx, $dy]) {
                $next = $curr->move($dir);

                if ($next !== null && !isset($visited[$next->id])) {
                    $next->x = $curr->x + $dx;
                    $next->y = $curr->y + $dy;
                    $visited[$next->id] = true;
                    $queue[] = $next;
                }
            }
        }

        return $lights[2026]->x.','.$lights[2026]->y;
    }
};
