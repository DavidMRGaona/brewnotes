import { Recipe } from '../../types/Recipe';

const mockRecipe: Recipe = {
  id: 1,
  name: 'V60 Pour Over',
  description: 'Classic pour over method with V60 dripper',
  coffeeAmount: 20,
  waterAmount: 300,
  waterTemperature: 92,
  grindSize: 'medium-fine',
  brewTime: 240,
  roastLevel: 'medium'
};

// Helper functions that we can test independently
const formatTime = (seconds: number): string => {
  const minutes = Math.floor(seconds / 60);
  const remainingSeconds = seconds % 60;
  return `${minutes}:${remainingSeconds.toString().padStart(2, '0')}`;
};

const calculateRatio = (coffeeAmount: number, waterAmount: number): string => {
  if (coffeeAmount === 0) return '1:0';
  const ratio = Math.round((waterAmount / coffeeAmount) * 10) / 10;
  return `1:${ratio}`;
};

describe('RecipeCard helpers', () => {
  describe('formatTime', () => {
    it('should format seconds to MM:SS format', () => {
      expect(formatTime(240)).toBe('4:00');
      expect(formatTime(90)).toBe('1:30');
      expect(formatTime(45)).toBe('0:45');
    });
  });

  describe('calculateRatio', () => {
    it('should calculate ratio correctly', () => {
      expect(calculateRatio(20, 300)).toBe('1:15');
      expect(calculateRatio(25, 375)).toBe('1:15');
      expect(calculateRatio(0, 300)).toBe('1:0');
    });
  });
});