# PHP Multiplayer Word Guessing Game 🎮

## 🧩 Overview

This is a **multiplayer word guessing game** built in **PHP 8+**, where multiple players can guess words to reveal hidden letters and earn points.  
Each game starts with a list of partially revealed words. Players take turns (or play simultaneously) to submit guesses.  
Correct guesses reveal letters or entire words — the first to reveal all words wins!

The system follows the rules and mechanics defined in the Geektastic coding challenge specification.

---

## 🚀 Features

- Supports multiple players  
- Each game starts with randomly revealed characters  
- Validates English words using a built-in vocabulary list (`wordlist.txt`)  
- Scores:
  - ✅ +10 points for exact word match  
  - ✅ +1 point per newly revealed letter  
- Ignores invalid, duplicate, or non-English guesses  
- Fully CLI-based — runs directly in your terminal  

---

## 🧠 Game Rules

1. Each word starts with **at least one revealed character**.  
2. Players submit guesses one at a time (no turn order enforced).  
3. A valid guess must:
   - Match all revealed characters  
   - Be the same length as the hidden words  
   - Exist in the English vocabulary list  
4. Exact matches earn **10 points** and fully reveal that word.  
5. Partial matches reveal the correct letters in the right positions and award **1 point per revealed letter**.  
6. The game ends when all words are fully revealed.

---

## 🖥️ Running the Game

### 1️⃣ Prerequisites
- PHP 8.1 or higher
- Composer (optional, for running tests)

### 2️⃣ Start the Game
From your project root directory (`candidate/`):

```bash
php game.php
