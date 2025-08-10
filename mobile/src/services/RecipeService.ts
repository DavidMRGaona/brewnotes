import axios, { AxiosInstance } from 'axios';
import { Recipe, CreateRecipeRequest, UpdateRecipeRequest, RecipesResponse } from '../types/Recipe';

export class RecipeService {
  private api: AxiosInstance;

  constructor(baseURL: string = 'http://localhost:8000/api') {
    this.api = axios.create({
      baseURL,
      headers: {
        'Accept': 'application/ld+json',
      },
    });
  }

  async getRecipes(): Promise<Recipe[]> {
    const response = await this.api.get<RecipesResponse>('/recipes');
    return response.data.member;
  }

  async getRecipe(id: number): Promise<Recipe> {
    const response = await this.api.get<Recipe>(`/recipes/${id}`);
    return response.data;
  }

  async createRecipe(recipe: CreateRecipeRequest): Promise<Recipe> {
    const response = await this.api.post<Recipe>('/recipes', recipe, {
      headers: {
        'Content-Type': 'application/ld+json',
      },
    });
    return response.data;
  }

  async updateRecipe(id: number, recipe: UpdateRecipeRequest): Promise<Recipe> {
    const response = await this.api.patch<Recipe>(`/recipes/${id}`, recipe, {
      headers: {
        'Content-Type': 'application/merge-patch+json',
      },
    });
    return response.data;
  }

  async deleteRecipe(id: number): Promise<void> {
    await this.api.delete(`/recipes/${id}`);
  }

  calculateRatio(coffeeAmount: number, waterAmount: number): number {
    if (coffeeAmount === 0) return 0;
    return Math.round((waterAmount / coffeeAmount) * 10) / 10;
  }
}