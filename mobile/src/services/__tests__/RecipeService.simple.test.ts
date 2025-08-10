import { RecipeService } from '../RecipeService';

describe('RecipeService', () => {
  let recipeService: RecipeService;

  beforeEach(() => {
    recipeService = new RecipeService();
  });

  describe('calculateRatio', () => {
    it('should calculate water to coffee ratio', () => {
      const ratio = recipeService.calculateRatio(20, 300);
      expect(ratio).toBe(15);
    });

    it('should handle zero coffee amount', () => {
      const ratio = recipeService.calculateRatio(0, 300);
      expect(ratio).toBe(0);
    });

    it('should round to one decimal place', () => {
      const ratio = recipeService.calculateRatio(23, 350);
      expect(ratio).toBe(15.2);
    });
  });
});