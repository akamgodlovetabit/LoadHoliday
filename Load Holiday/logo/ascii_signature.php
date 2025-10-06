<?php
class AsciiArtCommentAdvanced {
    private string $headerArt = <<<EOD
        █████╗ ██╗  ██╗ █████╗ ███╗   ███╗
       ██╔══██╗╚██╗██╔╝██╔══██╗████╗ ████║
       ███████║ ╚███╔╝ ███████║██╔████╔██║
       ██╔══██║ ██╔██╗ ██╔══██║██║╚██╔╝██║
       ██║  ██║██╔╝ ██╗██║  ██║██║ ╚═╝ ██║
       ╚═╝  ╚═╝╚═╝  ╚═╝╚═╝  ╚═╝╚═╝     ╚═╝
EOD;

    private string $title;

    private array $descriptions;

    public function __construct(string $title = "", array $descriptions = []) {
        $this->title = $title !== "" ? $title : "A K A M    —    G O D L O V E";
        $this->descriptions = !empty($descriptions) ? $descriptions : [
            'A' => 'Always Rising',
            'K' => 'Keen and Kind',
            'A' => 'Ambitious by Nature',
            'M' => 'Mastermind in Thought',
            '',
            'G' => 'Grace in Motion',
            'O' => 'Overflowing Light',
            'D' => 'Deep with Wisdom',
            'L' => 'Love-led in Action',
            'O' => 'Open-hearted',
            'V' => 'Victorious in Spirit',
            'E' => 'Eternal Flame',
            '',
            'T' => 'Tenacious and True',
            'A' => 'Adventurous Spirit',
            'B' => 'Brilliant Mind',
            'I' => 'Innovative Thinker',
            'T' => 'Trustworthy and Loyal',
        ];
    }

    private function generateBox(): string {
        $lines = [];
        foreach ($this->descriptions as $key => $desc) {
            if (trim($key) === '' && trim($desc) === '') {
                $lines[] = "";
            } else {
                $lines[] = "{$key} - {$desc}";
            }
        }

        $maxLength = 0;
        foreach ($lines as $line) {
            $length = strlen($line);
            if ($length > $maxLength) {
                $maxLength = $length;
            }
        }

        $boxWidth = $maxLength + 10;

        $topBorder = "╔" . str_repeat("═", $boxWidth) . "╗";
        $bottomBorder = "╚" . str_repeat("═", $boxWidth) . "╝";

        $boxedLines = [];
        foreach ($lines as $line) {
            if ($line === "") {
                $boxedLines[] = "║" . str_repeat(" ", $boxWidth) . "║";
            } else {
                $padding = $boxWidth - strlen($line);
                $boxedLines[] = "║     " . $line . str_repeat(" ", $padding - 5) . "║";
            }
        }

        return $topBorder . "\n" . implode("\n", $boxedLines) . "\n" . $bottomBorder;
    }

    public function getComment(): string {
        $comment = "<!--\n";
        $lines = explode("\n", $this->headerArt);
        foreach ($lines as $line) {
            $comment .= "    " . $line . "\n";
        }
        $comment .= "        " . $this->title . "\n\n";
        $comment .= $this->generateBox() . "\n";
        $comment .= "-->";
        return $comment;
    }

    public function printComment(): void {
        echo $this->getComment();
    }
}

// Usage:

$descriptions = [
    'A' => 'Always Rising',
    'K' => 'Keen and Kind',
    'A' => 'Ambitious by Nature',
    'M' => 'Mastermind in Thought',
    '',
    'G' => 'Grace in Motion',
    'O' => 'Overflowing Light',
    'D' => 'Deep with Wisdom',
    'L' => 'Love-led in Action',
    'O' => 'Open-hearted',
    'V' => 'Victorious in Spirit',
    'E' => 'Eternal Flame',
    '',
    'T' => 'Tenacious and True',
    'A' => 'Adventurous Spirit',
    'B' => 'Brilliant Mind',
    'I' => 'Innovative Thinker',
    'T' => 'Trustworthy and Loyal',
];

$title = "A K A M    G O D L O V E    T A B I T";

$ascii = new AsciiArtCommentAdvanced($title, $descriptions);
$ascii->printComment();
