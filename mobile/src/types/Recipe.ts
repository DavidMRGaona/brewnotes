export interface Recipe {
  id?: number;
  name: string;
  description?: string;
  coffeeAmount: number;
  waterAmount: number;
  waterTemperature: number;
  grindSize: string;
  brewTime: number;
  roastLevel: string;
  createdAt?: string;
}

export interface CreateRecipeRequest {
  name: string;
  description?: string;
  coffeeAmount: number;
  waterAmount: number;
  waterTemperature: number;
  grindSize: string;
  brewTime: number;
  roastLevel: string;
}

export interface UpdateRecipeRequest extends Partial<CreateRecipeRequest> {}

export interface RecipesResponse {
  '@context': string;
  '@id': string;
  '@type': string;
  totalItems: number;
  member: Recipe[];
}