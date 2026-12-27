<?php

declare(strict_types=1);

namespace rustcl\nav\form;

use function array_slice;
use function count;
use function explode;
use function implode;
use function intdiv;
use function max;
use function mb_str_split;
use function mb_strlen;
use function mb_substr;
use function preg_match;
use function preg_split;
use function rtrim;
use function str_contains;
use function str_repeat;
use function str_replace;
use function strlen;
use const PREG_SPLIT_DELIM_CAPTURE;
use const PREG_SPLIT_NO_EMPTY;

/**
 * Prepares the text of a menu button for HVUI. The pack only draws what it gets ("title\nsubtitle"),
 * so everything that depends on the length of the text is decided here.
 *
 * Titles are measured with the letter widths of Minecraft Ten, subtitles in visible characters.
 * Color codes take no space and are never cut in half.
 */
final class ButtonText{
	/** Room for a title on one button, in 1/1000 of the font size. */
	public const TITLE_WIDTH = 9200;
	/** Widths of the Minecraft Ten letters that differ from the usual one. */
	private const WIDTHS = [
		200 => " ", 310 => "!',.:;I`i|", 450 => "-1^", 460 => "[]", 520 => "*+=CLcl{}~", 660 => "?Nn", 730 => "#%&/\\", 800 => "MWmw", 947 => "@"
	];
	private const USUAL_WIDTH = 590;
	/** The pack shows exactly this many bytes as the title (NAME_BYTES in its tools/build.py). */
	public const TITLE_BYTES = 32;
	/** Characters of the normal font that fit on one subtitle line. */
	public const LINE_LENGTH = 18;
	/** Subtitle lines that fit under the title. */
	public const LINES = 2;

	public static function of(string $title, string $subtitle = "") : string{
		$title = self::shortenTitle(str_replace("\n", " ", $title));
		// the pack takes the title by its length in bytes, so it is always padded to the same one, evenly to stay centered
		$pad = max(0, self::TITLE_BYTES - strlen($title));
		$title = str_repeat(" ", intdiv($pad, 2)) . $title . str_repeat(" ", $pad - intdiv($pad, 2));
		return $subtitle === "" ? $title : $title . "\n" . self::wrap($subtitle);
	}

	/** Shortens a title until it fits on the button and in the bytes that the pack shows. */
	private static function shortenTitle(string $title) : string{
		$result = $title;
		for($length = self::length($title) - 1; $length > 2 && (self::titleWidth($result) > self::TITLE_WIDTH || strlen($result) > self::TITLE_BYTES); --$length){
			$result = self::shorten($title, $length);
		}
		return $result;
	}

	public static function titleWidth(string $title) : int{
		$width = 0;
		foreach(self::split($title) as $part){
			foreach(self::isCode($part) ? [] : mb_str_split($part, 1, "UTF-8") as $char){
				$charWidth = self::USUAL_WIDTH;
				foreach(self::WIDTHS as $special => $chars){
					if(str_contains($chars, $char)){
						$charWidth = $special;
						break;
					}
				}
				$width += $charWidth;
			}
		}
		return $width;
	}

	/** Cuts to $length visible characters and marks the cut with "..". */
	public static function shorten(string $text, int $length) : string{
		if(self::length($text) <= $length){
			return $text;
		}
		$left = $length - 2;
		$result = "";
		foreach(self::split($text) as $part){
			if(self::isCode($part)){
				$result .= $part;
				continue;
			}
			$result .= mb_substr($part, 0, $left, "UTF-8");
			$left -= mb_strlen($part, "UTF-8");
			if($left <= 0){
				break;
			}
		}
		return rtrim($result) . "..";
	}

	/** Breaks the subtitle at spaces; text that does not fit in the last line is shortened. */
	private static function wrap(string $text) : string{
		$lines = [];
		foreach(explode("\n", $text) as $paragraph){
			$line = "";
			foreach(explode(" ", $paragraph) as $word){
				$longer = $line === "" ? $word : $line . " " . $word;
				if($line !== "" && self::length($longer) > self::LINE_LENGTH){
					$lines[] = $line;
					$line = $word;
				}else{
					$line = $longer;
				}
			}
			$lines[] = $line;
		}
		if(count($lines) > self::LINES){
			$rest = implode(" ", array_slice($lines, self::LINES - 1));
			$lines = [...array_slice($lines, 0, self::LINES - 1), $rest];
		}
		foreach($lines as $i => $line){
			$lines[$i] = self::shorten($line, self::LINE_LENGTH);
		}
		return implode("\n", $lines);
	}

	public static function length(string $text) : int{
		$length = 0;
		foreach(self::split($text) as $part){
			$length += self::isCode($part) ? 0 : mb_strlen($part, "UTF-8");
		}
		return $length;
	}

	/** @return list<string> color codes and the text between them */
	private static function split(string $text) : array{
		$parts = preg_split('/(§[0-9a-v])/iu', $text, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
		return $parts === false ? [] : $parts;
	}

	private static function isCode(string $part) : bool{
		return preg_match('/^§[0-9a-v]$/iu', $part) === 1;
	}
}
