<?php
// Kelas TOPSIS Calculator - Technique for Order Preference Similarity Ideal Solution
class TOPSISCalculator {
    private array $criteriaWeights = [];
    private array $criteriaTypes = [];
    private array $decisionMatrix = [];
    private array $normalizedMatrix = [];
    private array $weightedMatrix = [];
    private array $idealPositive = [];
    private array $idealNegative = [];
    private array $distancesPositive = [];
    private array $distancesNegative = [];
    private array $preferenceScores = [];

    public function setCriteriaWeights(array $weights): void {
        $this->criteriaWeights = $weights;
    }

    public function setCriteriaTypes(array $types): void {
        $this->criteriaTypes = $types;
    }

    public function setDecisionMatrix(array $matrix): void {
        $this->decisionMatrix = $matrix;
    }

    public function calculate(): array {
        $alternatives = count($this->decisionMatrix);
        $criteria = count($this->criteriaWeights);

        if ($alternatives < 1 || $criteria < 1) {
            return ['error' => 'Data tidak lengkap'];
        }

        $this->normalizeDecisionMatrix();
        $this->calculateWeightedMatrix();
        $this->calculateIdealSolutions();
        $this->calculateDistances();
        $this->calculatePreferenceScores();

        // Urutkan berdasarkan nilai preferensi (descending)
        arsort($this->preferenceScores);

        return [
            'normalized_matrix' => $this->normalizedMatrix,
            'weighted_matrix' => $this->weightedMatrix,
            'ideal_positive' => $this->idealPositive,
            'ideal_negative' => $this->idealNegative,
            'distances_positive' => $this->distancesPositive,
            'distances_negative' => $this->distancesNegative,
            'preference_scores' => $this->preferenceScores
        ];
    }

    private function normalizeDecisionMatrix(): void {
        $rows = count($this->decisionMatrix);
        $cols = count($this->criteriaWeights);

        // Hitung akar kuadrat tiap kriteria
        $sqrtSums = [];
        for ($j = 0; $j < $cols; $j++) {
            $sum = 0;
            for ($i = 0; $i < $rows; $i++) {
                $sum += pow($this->decisionMatrix[$i][$j], 2);
            }
            $sqrtSums[$j] = sqrt($sum);
        }

        // Normalisasi matriks
        for ($i = 0; $i < $rows; $i++) {
            for ($j = 0; $j < $cols; $j++) {
                $this->normalizedMatrix[$i][$j] = $sqrtSums[$j] > 0 
                    ? $this->decisionMatrix[$i][$j] / $sqrtSums[$j] 
                    : 0;
            }
        }
    }

    private function calculateWeightedMatrix(): void {
        $rows = count($this->normalizedMatrix);
        $cols = count($this->criteriaWeights);

        for ($i = 0; $i < $rows; $i++) {
            for ($j = 0; $j < $cols; $j++) {
                $this->weightedMatrix[$i][$j] = $this->normalizedMatrix[$i][$j] * $this->criteriaWeights[$j];
            }
        }
    }

    private function calculateIdealSolutions(): void {
        $cols = count($this->criteriaWeights);

        for ($j = 0; $j < $cols; $j++) {
            $columnValues = array_column($this->weightedMatrix, $j);
            
            if ($this->criteriaTypes[$j] === 'benefit') {
                $this->idealPositive[$j] = max($columnValues);
                $this->idealNegative[$j] = min($columnValues);
            } else {
                $this->idealPositive[$j] = min($columnValues);
                $this->idealNegative[$j] = max($columnValues);
            }
        }
    }

    private function calculateDistances(): void {
        $rows = count($this->weightedMatrix);
        $cols = count($this->criteriaWeights);

        for ($i = 0; $i < $rows; $i++) {
            $dPos = 0;
            $dNeg = 0;
            
            for ($j = 0; $j < $cols; $j++) {
                $dPos += pow($this->weightedMatrix[$i][$j] - $this->idealPositive[$j], 2);
                $dNeg += pow($this->weightedMatrix[$i][$j] - $this->idealNegative[$j], 2);
            }
            
            $this->distancesPositive[$i] = sqrt($dPos);
            $this->distancesNegative[$i] = sqrt($dNeg);
        }
    }

    private function calculatePreferenceScores(): void {
        $rows = count($this->distancesPositive);

        for ($i = 0; $i < $rows; $i++) {
            $totalDistance = $this->distancesPositive[$i] + $this->distancesNegative[$i];
            $this->preferenceScores[$i] = $totalDistance > 0 
                ? $this->distancesNegative[$i] / $totalDistance 
                : 0;
        }
    }

    public function getRanks(): array {
        return $this->preferenceScores;
    }
}