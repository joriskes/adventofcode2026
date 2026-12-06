<?php

class Light {
    /** @param Light[] $links */
    public array $links = [];

    public Light | null $north = null;
    public Light | null $east = null;
    public Light | null $south = null;
    public Light | null $west = null;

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
            dd("Could not find");
        }

        return intval($found->id);
    }

    public function part2(string $input): mixed
    {
        return null;
    }
};
