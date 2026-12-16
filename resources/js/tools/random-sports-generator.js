import { randomInt } from '../lib/words.js';

const SPORTS = [
    'Archery', 'Badminton', 'Baseball', 'Basketball', 'Beach volleyball', 'Biathlon', 'Bobsleigh', 'Bowling', 'Boxing', 'Canoeing',
    'Climbing', 'Cricket', 'Croquet', 'Curling', 'Cycling', 'Darts', 'Diving', 'Dodgeball', 'Equestrian', 'Fencing',
    'Field hockey', 'Figure skating', 'Football (soccer)', 'Frisbee', 'Golf', 'Gymnastics', 'Handball', 'Hiking', 'Ice hockey', 'Judo',
    'Karate', 'Kayaking', 'Kickboxing', 'Lacrosse', 'Marathon', 'Mountain biking', 'Netball', 'Orienteering', 'Paddleboarding', 'Pickleball',
    'Polo', 'Rowing', 'Rugby', 'Sailing', 'Skateboarding', 'Skiing', 'Snowboarding', 'Softball', 'Squash', 'Surfing',
    'Swimming', 'Table tennis', 'Taekwondo', 'Tennis', 'Track and field', 'Triathlon', 'Ultimate', 'Volleyball', 'Water polo', 'Weightlifting',
    'Wrestling', 'Yoga',
];

export function transform(input, { count }) {
    const pool = [...SPORTS];
    const total = Math.min(Math.max(Number(count) || 1, 1), pool.length);

    return Array.from({ length: total }, () => pool.splice(randomInt(pool.length), 1)[0]).join('\n');
}
