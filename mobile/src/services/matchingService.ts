import api from '../config/api';
import { User } from './authService';

export interface Swipe {
  id: number;
  swiper_id: number;
  swiped_id: number;
  direction: 'left' | 'right';
  created_at: string;
}

export interface Match {
  id: number;
  user1_id: number;
  user2_id: number;
  created_at: string;
  user?: User;
}

export interface Message {
  id: number;
  match_id: number;
  sender_id: number;
  content: string;
  read: boolean;
  created_at: string;
}

class MatchingService {
  // Get potential matches (users to swipe)
  async getPotentialMatches(): Promise<User[]> {
    try {
      const response = await api.get('/matches/potential');
      return response.data;
    } catch (error) {
      throw error;
    }
  }

  // Swipe on a user
  async swipeUser(userId: number, direction: 'left' | 'right'): Promise<{ isMatch: boolean; match?: Match }> {
    try {
      const response = await api.post('/matches/swipe', {
        swiped_id: userId,
        direction,
      });
      return response.data;
    } catch (error) {
      throw error;
    }
  }

  // Get user's matches
  async getMatches(): Promise<Match[]> {
    try {
      const response = await api.get('/matches');
      return response.data;
    } catch (error) {
      throw error;
    }
  }

  // Get messages for a match
  async getMessages(matchId: number): Promise<Message[]> {
    try {
      const response = await api.get(`/matches/${matchId}/messages`);
      return response.data;
    } catch (error) {
      throw error;
    }
  }

  // Send a message
  async sendMessage(matchId: number, content: string): Promise<Message> {
    try {
      const response = await api.post(`/matches/${matchId}/messages`, {
        content,
      });
      return response.data;
    } catch (error) {
      throw error;
    }
  }

  // Mark messages as read
  async markMessagesAsRead(matchId: number): Promise<void> {
    try {
      await api.put(`/matches/${matchId}/messages/read`);
    } catch (error) {
      throw error;
    }
  }

  // Get unread message count
  async getUnreadCount(): Promise<number> {
    try {
      const response = await api.get('/matches/unread-count');
      return response.data.count;
    } catch (error) {
      return 0;
    }
  }
}

export default new MatchingService();
