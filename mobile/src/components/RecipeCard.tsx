import React from 'react';
import { View, Text, TouchableOpacity, StyleSheet } from 'react-native';
import { Recipe } from '../types/Recipe';

interface RecipeCardProps {
  recipe: Recipe;
  onPress?: (recipe: Recipe) => void;
}

export const RecipeCard: React.FC<RecipeCardProps> = ({ recipe, onPress }) => {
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

  const handlePress = () => {
    if (onPress) {
      onPress(recipe);
    }
  };

  return (
    <TouchableOpacity 
      style={styles.card} 
      onPress={handlePress}
      testID="recipe-card"
    >
      <View style={styles.header}>
        <Text style={styles.name}>{recipe.name}</Text>
        <Text style={styles.ratio}>{calculateRatio(recipe.coffeeAmount, recipe.waterAmount)}</Text>
      </View>
      
      {recipe.description && (
        <Text style={styles.description}>{recipe.description}</Text>
      )}
      
      <View style={styles.details}>
        <View style={styles.detailRow}>
          <Text style={styles.detailText}>{recipe.coffeeAmount}g coffee</Text>
          <Text style={styles.detailText}>{recipe.waterAmount}ml water</Text>
        </View>
        
        <View style={styles.detailRow}>
          <Text style={styles.detailText}>{formatTime(recipe.brewTime)}</Text>
          <Text style={styles.detailText}>{recipe.waterTemperature}°C</Text>
        </View>
        
        <View style={styles.detailRow}>
          <Text style={styles.detailText}>{recipe.grindSize}</Text>
          <Text style={styles.detailText}>{recipe.roastLevel}</Text>
        </View>
      </View>
    </TouchableOpacity>
  );
};

const styles = StyleSheet.create({
  card: {
    backgroundColor: '#fff',
    borderRadius: 12,
    padding: 16,
    marginVertical: 8,
    marginHorizontal: 16,
    shadowColor: '#000',
    shadowOffset: {
      width: 0,
      height: 2,
    },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 3,
  },
  header: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 8,
  },
  name: {
    fontSize: 18,
    fontWeight: 'bold',
    color: '#333',
    flex: 1,
  },
  ratio: {
    fontSize: 16,
    fontWeight: '600',
    color: '#8B4513',
    backgroundColor: '#F5E6D3',
    paddingHorizontal: 8,
    paddingVertical: 4,
    borderRadius: 6,
  },
  description: {
    fontSize: 14,
    color: '#666',
    marginBottom: 12,
    lineHeight: 20,
  },
  details: {
    gap: 8,
  },
  detailRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
  },
  detailText: {
    fontSize: 14,
    color: '#555',
  },
});