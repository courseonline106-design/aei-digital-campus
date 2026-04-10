/*
 * AEI Digital Campus - Student Report Generator (Java)
 * This utility generates student reports with marks and attendance
 * 
 * Compile: javac StudentReportGenerator.java
 * Run: java StudentReportGenerator
 */

import java.io.*;
import java.util.*;

class Student {
    String name;
    String rollNumber;
    String course;
    int semester;
    
    public Student(String name, String rollNumber, String course, int semester) {
        this.name = name;
        this.rollNumber = rollNumber;
        this.course = course;
        this.semester = semester;
    }
}

class SubjectResult {
    String subjectName;
    int marksObtained;
    int totalMarks;
    char grade;
    double attendancePercentage;
    
    public SubjectResult(String subjectName, int marksObtained, int totalMarks, double attendancePercentage) {
        this.subjectName = subjectName;
        this.marksObtained = marksObtained;
        this.totalMarks = totalMarks;
        this.attendancePercentage = attendancePercentage;
        this.grade = calculateGrade();
    }
    
    private char calculateGrade() {
        if (totalMarks == 0) return 'F';
        double percentage = (marksObtained * 100.0) / totalMarks;
        
        if (percentage >= 90) return 'O';
        else if (percentage >= 80) return 'A';
        else if (percentage >= 70) return 'B';
        else if (percentage >= 60) return 'C';
        else if (percentage >= 50) return 'D';
        else if (percentage >= 40) return 'E';
        else return 'F';
    }
}

public class StudentReportGenerator {
    
    // Function to generate grade report for a student
    public static void generateReport(Student student, List<SubjectResult> results, String outputFile) {
        try {
            PrintWriter writer = new PrintWriter(new FileWriter(outputFile));
            
            // Write header
            writer.println("============================================================");
            writer.println("           AEI DIGITAL CAMPUS - STUDENT REPORT");
            writer.println("              Assam Engineering Institute");
            writer.println("============================================================\n");
            
            // Student Information
            writer.println("STUDENT INFORMATION");
            writer.println("-------------------");
            writer.println("Name:           " + student.name);
            writer.println("Roll Number:    " + student.rollNumber);
            writer.println("Course:         " + student.course);
            writer.println("Semester:       " + student.semester);
            writer.println();
            
            // Subject-wise Results
            writer.println("SUBJECT-WISE RESULTS");
            writer.println("--------------------");
            writer.printf("%-25s %-10s %-10s %-8s %-12s%n", 
                         "Subject", "Marks", "Total", "Grade", "Attendance");
            writer.println("------------------------------------------------------------------------");
            
            int totalMarksObtained = 0;
            int totalMaxMarks = 0;
            double totalAttendance = 0;
            
            for (SubjectResult result : results) {
                writer.printf("%-25s %-10d %-10d %-8c %-.2f%%%n",
                             result.subjectName,
                             result.marksObtained,
                             result.totalMarks,
                             result.grade,
                             result.attendancePercentage);
                
                totalMarksObtained += result.marksObtained;
                totalMaxMarks += result.totalMarks;
                totalAttendance += result.attendancePercentage;
            }
            
            writer.println("------------------------------------------------------------------------");
            writer.println();
            
            // Summary
            writer.println("SUMMARY");
            writer.println("-------");
            double overallPercentage = (totalMaxMarks > 0) ? 
                (totalMarksObtained * 100.0) / totalMaxMarks : 0;
            double avgAttendance = results.size() > 0 ? 
                totalAttendance / results.size() : 0;
            
            char finalGrade = calculateFinalGrade(overallPercentage);
            
            writer.println("Total Marks Obtained: " + totalMarksObtained + "/" + totalMaxMarks);
            writer.printf("Overall Percentage:   %.2f%%%n", overallPercentage);
            writer.println("Final Grade:          " + finalGrade);
            writer.printf("Average Attendance:   %.2f%%%n", avgAttendance);
            writer.println();
            
            // Remarks
            writer.println("REMARKS");
            writer.println("-------");
            if (finalGrade != 'F' && avgAttendance >= 75) {
                writer.println("Status: PASSED - Eligible for next semester");
                writer.println(getRemark(finalGrade));
            } else if (avgAttendance < 75) {
                writer.println("Status: ATTENTION REQUIRED - Low attendance");
                writer.println("Student needs to improve attendance to be eligible for exams.");
            } else {
                writer.println("Status: FAILED - Needs improvement");
                writer.println("Student should focus on studies and attend remedial classes.");
            }
            
            writer.println();
            writer.println("============================================================");
            writer.println("                    END OF REPORT");
            writer.println("         Generated by AEI Digital Campus System");
            writer.println("         Date: " + new Date());
            writer.println("============================================================");
            
            writer.close();
            
            System.out.println("Report generated successfully: " + outputFile);
            
        } catch (IOException e) {
            System.err.println("Error writing report: " + e.getMessage());
        }
    }
    
    // Function to calculate final grade
    private static char calculateFinalGrade(double percentage) {
        if (percentage >= 90) return 'O';
        else if (percentage >= 80) return 'A';
        else if (percentage >= 70) return 'B';
        else if (percentage >= 60) return 'C';
        else if (percentage >= 50) return 'D';
        else if (percentage >= 40) return 'E';
        else return 'F';
    }
    
    // Function to get remark based on grade
    private static String getRemark(char grade) {
        switch(grade) {
            case 'O': return "Outstanding performance! Keep it up.";
            case 'A': return "Excellent work! Very impressive.";
            case 'B': return "Good performance. Keep improving.";
            case 'C': return "Average performance. Need more effort.";
            case 'D': return "Below average. Requires attention.";
            case 'E': return "Poor performance. Immediate improvement needed.";
            default: return "Failed. Must retake examinations.";
        }
    }
    
    // Display report on console
    public static void displayReport(Student student, List<SubjectResult> results) {
        System.out.println("\n============================================================");
        System.out.println("           AEI DIGITAL CAMPUS - STUDENT REPORT");
        System.out.println("              Assam Engineering Institute");
        System.out.println("============================================================\n");
        
        System.out.println("STUDENT INFORMATION");
        System.out.println("-------------------");
        System.out.println("Name:           " + student.name);
        System.out.println("Roll Number:    " + student.rollNumber);
        System.out.println("Course:         " + student.course);
        System.out.println("Semester:       " + student.semester);
        System.out.println();
        
        System.out.println("SUBJECT-WISE RESULTS");
        System.out.println("--------------------");
        System.out.printf("%-25s %-10s %-10s %-8s %-12s%n", 
                         "Subject", "Marks", "Total", "Grade", "Attendance");
        System.out.println("------------------------------------------------------------------------");
        
        int totalMarksObtained = 0;
        int totalMaxMarks = 0;
        double totalAttendance = 0;
        
        for (SubjectResult result : results) {
            System.out.printf("%-25s %-10d %-10d %-8c %-.2f%%%n",
                         result.subjectName,
                         result.marksObtained,
                         result.totalMarks,
                         result.grade,
                         result.attendancePercentage);
            
            totalMarksObtained += result.marksObtained;
            totalMaxMarks += result.totalMarks;
            totalAttendance += result.attendancePercentage;
        }
        
        System.out.println("------------------------------------------------------------------------");
        
        double overallPercentage = (totalMaxMarks > 0) ? 
            (totalMarksObtained * 100.0) / totalMaxMarks : 0;
        double avgAttendance = results.size() > 0 ? 
            totalAttendance / results.size() : 0;
        char finalGrade = calculateFinalGrade(overallPercentage);
        
        System.out.println("\nSUMMARY");
        System.out.println("-------");
        System.out.println("Total Marks Obtained: " + totalMarksObtained + "/" + totalMaxMarks);
        System.out.printf("Overall Percentage:   %.2f%%%n", overallPercentage);
        System.out.println("Final Grade:          " + finalGrade);
        System.out.printf("Average Attendance:   %.2f%%%n", avgAttendance);
        System.out.println("\nRemarks: " + getRemark(finalGrade));
        
        System.out.println("\n============================================================");
    }
    
    public static void main(String[] args) {
        System.out.println("========================================");
        System.out.println("  AEI Digital Campus - Report Generator");
        System.out.println("           (Java Desktop Tool)");
        System.out.println("========================================");
        
        // Create sample student
        Student student = new Student("Amit Das", "CSE2021001", "B.Tech CSE", 3);
        
        // Create sample results
        List<SubjectResult> results = new ArrayList<>();
        results.add(new SubjectResult("Data Structures", 78, 100, 85.5));
        results.add(new SubjectResult("Database Management", 85, 100, 90.0));
        results.add(new SubjectResult("Object Oriented Programming", 88, 100, 88.5));
        results.add(new SubjectResult("Digital Electronics", 72, 100, 75.0));
        results.add(new SubjectResult("Engineering Mathematics", 82, 100, 92.0));
        
        // Display report on console
        displayReport(student, results);
        
        // Generate output file
        generateReport(student, results, "student_report.txt");
        
        System.out.println("\nProcess completed successfully!");
    }
}
