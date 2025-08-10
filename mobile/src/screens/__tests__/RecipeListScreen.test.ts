import { Recipe } from '../../types/Recipe';

const mockRecipes: Recipe[] = [
  {
    id: 1,
    name: 'V60 Pour Over',
    description: 'Classic pour over method',
    coffeeAmount: 20,
    waterAmount: 300,
    waterTemperature: 92,
    grindSize: 'medium-fine',
    brewTime: 240,
    roastLevel: 'medium'
  },
  {
    id: 2,
    name: 'French Press',
    description: 'Full immersion brewing',
    coffeeAmount: 30,
    waterAmount: 450,
    waterTemperature: 95,
    grindSize: 'coarse',
    brewTime: 240,
    roastLevel: 'medium-dark'
  }
];

// Test the logic that would be in RecipeListScreen
describe('RecipeListScreen logic', () => {
  it('should filter recipes by name', () => {
    const searchTerm = 'v60';
    const filtered = mockRecipes.filter(recipe => 
      recipe.name.toLowerCase().includes(searchTerm.toLowerCase())
    );
    
    expect(filtered).toHaveLength(1);
    expect(filtered[0].name).toBe('V60 Pour Over');
  });

  it('should sort recipes by name', () => {
    const sorted = [...mockRecipes].sort((a, b) => 
      a.name.localeCompare(b.name)
    );
    
    expect(sorted[0].name).toBe('French Press');
    expect(sorted[1].name).toBe('V60 Pour Over');
  });

  it('should filter recipes by grind size', () => {
    const grindSize = 'coarse';
    const filtered = mockRecipes.filter(recipe => 
      recipe.grindSize === grindSize
    );
    
    expect(filtered).toHaveLength(1);
    expect(filtered[0].name).toBe('French Press');
  });
});