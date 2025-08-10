import React from 'react';
import { StyleSheet, Text, View, ScrollView, SafeAreaView } from 'react-native';
import { RecipeCard } from './src/components/RecipeCard';
import { Recipe } from './src/types/Recipe';

// Mock data for now - in a real app this would come from the API
const mockRecipes: Recipe[] = [
  {
    id: 1,
    name: 'V60 Pour Over',
    description: 'Método clásico de goteo con filtro V60. Resalta la acidez y notas florales del café.',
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
    description: 'Método de inmersión completa que produce un café con cuerpo y sabor intenso.',
    coffeeAmount: 30,
    waterAmount: 450,
    waterTemperature: 95,
    grindSize: 'coarse',
    brewTime: 240,
    roastLevel: 'medium-dark'
  },
  {
    id: 3,
    name: 'AeroPress',
    description: 'Método versátil que combina inmersión y presión para un café suave y concentrado.',
    coffeeAmount: 17,
    waterAmount: 250,
    waterTemperature: 85,
    grindSize: 'fine',
    brewTime: 90,
    roastLevel: 'medium'
  }
];

export default function App() {
  const handleRecipePress = (recipe: Recipe) => {
    console.log('Recipe pressed:', recipe.name);
    // TODO: Navigate to recipe detail screen
  };

  return (
    <SafeAreaView style={styles.container}>
      <View style={styles.header}>
        <Text style={styles.title}>☕ Coffee Recipes</Text>
        <Text style={styles.subtitle}>Recetas de café de especialidad</Text>
      </View>
      
      <ScrollView style={styles.scrollView}>
        {mockRecipes.map((recipe) => (
          <RecipeCard
            key={recipe.id}
            recipe={recipe}
            onPress={handleRecipePress}
          />
        ))}
      </ScrollView>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#f5f5f5',
  },
  header: {
    backgroundColor: '#8B4513',
    paddingVertical: 20,
    paddingHorizontal: 16,
    alignItems: 'center',
  },
  title: {
    fontSize: 24,
    fontWeight: 'bold',
    color: '#fff',
    marginBottom: 4,
  },
  subtitle: {
    fontSize: 16,
    color: '#F5E6D3',
  },
  scrollView: {
    flex: 1,
  },
});