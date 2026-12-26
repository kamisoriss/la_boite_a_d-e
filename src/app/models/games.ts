export interface Games {
  id_games: number;
  title: string;
  description: string | null;
  image_url: string | null;
  category: string;
  min_players: number;
  max_players: number;
  duration_min: number;
  difficulty: string;
  status: 'AVAILABLE' | 'MAINTENANCE' | 'LOST';
  is_available?: boolean;
  rule_summary: string | null;
}
